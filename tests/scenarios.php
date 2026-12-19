<?php
declare(strict_types=1);

use App\About\AboutContent;
use App\Finance\Billing;
use App\Finance\Ledger;
use App\Finance\FinanceInput;
use App\Requests\ClientRequests;
use App\Sales\Sales;

require dirname(__DIR__) . '/vendor/autoload.php';

// Exclusivement dans la copie jetable construite par livraison.py.
$socket = dirname(__DIR__, 2) . '/s';
if (PHP_SAPI !== 'cli' || !is_file(dirname($socket) . '/qa.conf') || !file_exists($socket)) {
    throw new RuntimeException('Lancer tests/livraison.py dans un environnement de test.');
}
$db = new PDO("mysql:unix_socket=$socket;dbname=qa;charset=utf8mb4", 'root', trim(file_get_contents(dirname($socket) . '/password')), [
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
function verify(bool $ok, string $label): void
{
    if (!$ok) {
        throw new RuntimeException($label);
    }
}
$requests = new ClientRequests($db);
$sales = new Sales($db);
switch ($argv[1]) {
    case 'prepare':
        $about = new AboutContent($db);
        $about->saveProfile(['headline' => 'Atelier fictif'] + AboutContent::defaults(), false, null, false);
        $about->publish();
        $db->exec("UPDATE services SET duration_minutes=30, service_mode='workshop' WHERE id=2");
        $day = date('Y-m-d', strtotime('+7 days'));
        $requests->addOpening(['resource'=>'Test', 'location'=>'Atelier', 'mode'=>'workshop',
            'start'=>$day.'T10:00', 'end'=>$day.'T11:00']);
        $requests->updateQuote(1, 'accepted', '120.00', 'Accord fictif', '');
        break;
    case 'book':
    case 'convert':
        // Les deux processus ouvrent leur propre connexion avant le signal de départ.
        touch(dirname($socket) . '/ready' . $argv[2]);
        for ($i = 0; $i < 500 && !is_file(dirname($socket) . '/go'); $i++) {
            usleep(10000);
        }
        verify($i < 500, 'Synchronisation');
        if ($argv[1] === 'convert') {
            echo $sales->convertQuote(1, 1);
            break;
        }
        try {
            $requests->book(2, 1, true, ['Test', 'test'.$argv[2].'@example.invalid', '', ''],
                'Essai', bin2hex(random_bytes(32)));
            echo 'ok';
        } catch (DomainException $error) {
            verify(str_contains($error->getMessage(), 'créneau'), 'Erreur de réservation inattendue');
            echo 'occupé';
        }
        break;
    case 'invoice':
        verify((int)$db->query("SELECT COUNT(*) FROM appointments WHERE status='confirmed' AND slot_id=1")->fetchColumn() === 1, 'Créneau');
        verify((int)$db->query('SELECT COUNT(*) FROM orders')->fetchColumn() === 1, 'Conversion');
        $db->exec("UPDATE services SET price_type='fixed', price_amount=150 WHERE id=2");
        verify($sales->order(1)['items'][0]['unit_price'] === '120.00', 'Prix convenu');
        $billing = new Billing($db);
        $profile = FinanceInput::issuer(['name'=>'Test', 'address'=>'Rue fictive', 'postal'=>'00000',
            'city'=>'Test', 'siren'=>'000000000', 'registration'=>'Essai', 'discount'=>'Aucun',
            'regime'=>'taxable', 'vat_number'=>'FR00000000000']);
        $billing->saveProfile($profile);
        $today = FinanceInput::today();
        $ledger = new Ledger($db);
        $key = bin2hex(random_bytes(32));
        for ($attempt = 0; $attempt < 2; $attempt++) {
            $ledger->payment(1, $today, 'payment', 'card', '80.05', 'Test', 1, $key);
        }
        foreach (['payment' => '39.96', 'refund' => '80.06'] as $direction => $amount) {
            try {
                $ledger->payment(1, $today, $direction, 'card', $amount, 'Test', 1, bin2hex(random_bytes(32)));
                throw new RuntimeException('Dépassement accepté');
            } catch (DomainException $error) {
                verify(str_contains($error->getMessage(), 'dépasse'), 'Limite de règlement');
            }
        }
        $ledger->payment(1, $today, 'refund', 'card', '20.10', 'Test', 1, bin2hex(random_bytes(32)));
        verify($ledger->order(1)['net_paid'] === '59.95', 'Solde net');
        $input = ['buyer_name'=>'Test', 'buyer_address'=>'Rue test', 'buyer_postal'=>'00000',
            'buyer_city'=>'Test', 'buyer_type'=>'individual', 'service_on'=>$today, 'due_on'=>$today, 'vat_rate'=>'20'];
        $id = $billing->issue(1, $input, 1);
        verify($billing->issue(1, $input, 1) === $id, 'Double facturation');
        $pdf = $billing->pdf($id)['pdf'];
        verify(str_starts_with($pdf, '%PDF-'), 'PDF');
        $billing->saveProfile(['name'=>'Autre nom'] + $profile);
        $credit = $billing->credit($id, 'Annulation fictive', 1);
        verify($billing->pdf($id)['pdf'] === $pdf, 'Archive modifiée');
        verify($billing->credit($id, 'Annulation fictive', 1) === $credit, 'Double avoir');
        verify($db->query('SELECT kind,total_ht,tax_amount,total_ttc FROM invoices ORDER BY id')->fetchAll(PDO::FETCH_NUM)
            === [['invoice','100.00','20.00','120.00'],['credit','100.00','20.00','120.00']], 'Totaux et avoir');
        break;
    default:
        throw new InvalidArgumentException('Scénario inconnu');
}
