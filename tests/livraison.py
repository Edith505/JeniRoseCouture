"""Recette Linux isolée. Voir docs/livraison.md pour les prérequis."""

import gzip
import secrets
import socketserver
import threading
from html import unescape
import requests, subprocess as sp, tempfile, shutil, os, time, json, re, xml.etree.ElementTree as ET
from pathlib import Path


def call(*args, **kwargs):
    return sp.run(args, check=True, **kwargs)


if not __debug__ or os.geteuid() == 0:
    raise SystemExit("Exécuter sans privilèges et sans option -O")
app = Path(__file__).resolve().parents[1]
for k in list(os.environ):
    if k.startswith(("DB_", "MAIL_", "MYSQL_", "SITE_", "APP_", "GNUPG")):
        del os.environ[k]

with tempfile.TemporaryDirectory(prefix="qa") as d:
    root = Path(d).resolve()
    site = root / "site"
    site.mkdir()
    for folder in ["app", "public", "vendor", "bin", "tests"]:
        shutil.copytree(
            app / folder, site / folder, ignore=shutil.ignore_patterns("robots.txt", "sitemap.xml")
        )
    for folder in ["data", "logs", "sess"]:
        (root / folder).mkdir()
    sock = str(root / "s")

    opts = [
        os.environ.get("QA_MYSQLD", "/usr/sbin/mysqld"),
        "--no-defaults",
        "--basedir=/usr",
        "--datadir=" + str(root / "data"),
        "--log-error=" + str(root / "db.log"),
    ]
    call(*opts, "--initialize-insecure", timeout=30)
    mysql = sp.Popen(
        opts
        + ["--skip-networking", "--mysqlx=OFF", "--socket=" + sock, "--pid-file=" + str(root / "qa.pid")]
    )
    apache = None
    try:
        for i in range(100):
            if os.path.exists(sock):
                break
            time.sleep(0.1)
        else:
            raise RuntimeError("Socket MySQL indisponible")

        def sql(query):
            call("mysql", "--no-defaults", "-S", sock, "-uroot", input=query, text=True)

        sql(
            "CREATE DATABASE qa CHARACTER SET utf8mb4; USE qa;"
            + "\n".join(
                p.read_text()
                for folder in ["migrations", "seeders"]
                for p in sorted((app / "database" / folder).glob("*.sql"))
            )
        )
        db_password = secrets.token_hex(24)
        (root / "password").write_text(db_password)
        (site / ".env").write_text(
            f"APP_ENV=production\nDB_NAME=qa\nDB_HOST=localhost\nDB_USER=root\nDB_PASSWORD={db_password}\nDB_PORT=3306\nMAIL_TRANSPORT=disabled\nSITE_URL=https://atelier.example\nSITE_INDEXABLE=1\n"
        )
        sql(f"ALTER USER 'root'@'localhost' IDENTIFIED BY '{db_password}';")
        call("php", "-d", "pdo_mysql.default_socket=" + sock, site / "bin/seed-catalogue.php")
        call(
            "mysql",
            "--no-defaults",
            "-S",
            sock,
            "-uroot",
            "qa",
            "-e",
            "update services set price_is_demo=0 where id in (1,2,3); update services set is_enabled=0 where id=3",
            env=dict(os.environ, MYSQL_PWD=db_password),
        )
        call(
            "openssl",
            "req",
            "-x509",
            "-newkey",
            "rsa:2048",
            "-nodes",
            "-days",
            "1",
            "-keyout",
            root / "key",
            "-out",
            root / "crt",
            "-subj",
            "/CN=localhost",
            "-addext",
            "subjectAltName=IP:127.0.0.1",
            stderr=sp.DEVNULL,
        )
        modules = "mpm_prefork authz_core mime alias dir ssl headers env filter deflate".split()
        conf = (
            f"""ServerRoot "{root}"
PidFile "{root}/apache.pid"
DefaultRuntimeDir "{root}"
ServerName localhost
Listen 127.0.0.1:8378
Listen 127.0.0.1:8478
"""
            + "".join(f"LoadModule {m}_module /usr/lib/apache2/modules/mod_{m}.so\n" for m in modules)
            + f"""
LoadModule php_module "{os.environ.get("QA_MODPHP","/usr/lib/apache2/modules/libphp8.5.so")}"
TypesConfig /etc/mime.types
ErrorLog "{root}/logs/main"
StartServers 1
MinSpareServers 1
MaxSpareServers 2
MaxRequestWorkers 5
ServerLimit 5
<FilesMatch "\\.php$">
SetHandler application/x-httpd-php
</FilesMatch>
php_admin_value pdo_mysql.default_socket "{sock}"
php_admin_value session.save_path "{root}/sess"
<Directory />
Require all denied
</Directory>
"""
        )
        conf += (
            (app / "deploy/apache-production.conf.example")
            .read_text()
            .replace("*:80>", "127.0.0.1:8378>")
            .replace("*:443>", "127.0.0.1:8478>")
            .replace("/srv/jeni", str(site))
            .replace("/etc/ssl/jeni/fullchain.pem", str(root / "crt"))
            .replace("/etc/ssl/jeni/privkey.pem", str(root / "key"))
            .replace("${APACHE_LOG_DIR}", str(root / "logs"))
        )
        (root / "qa.conf").write_text(conf)
        httpd = ["/usr/sbin/apache2", "-f", root / "qa.conf"]
        call(*httpd, "-t")
        apache = sp.Popen(httpd + ["-DFOREGROUND"], start_new_session=True)
        time.sleep(0.45)
        s = requests.Session()
        s.trust_env = False
        s.verify = str(root / "crt")
        url = "https://127.0.0.1:8478"

        def get(path):
            r = s.get(url + path, timeout=6)
            assert r.status_code == 200, (path, r.status_code, r.text[:120])
            return r

        assert apache.poll() is None
        assert (
            s.get("http://127.0.0.1:8378/contact", allow_redirects=False, timeout=5).status_code == 301
        )
        for path in ["/.env", "/vendor/autoload.php", "/storage/", "/tests/scenarios.php", "/inconnue"]:
            assert s.get(url + path, timeout=5).status_code in (403, 404), path
        assert "max-age=" in get("/").headers["Strict-Transport-Security"]
        for path in [
            "/contact",
            "/faq",
            "/galerie",
            "/reservation",
            "/confidentialite",
            "/mentions-legales",
        ]:
            get(path)
        robots = get("/robots.txt").text
        print(robots)
        assert "https://atelier.example/sitemap.xml" in robots
        locs = [
            n.text
            for n in ET.fromstring(get("/sitemap.xml").content).iter(
                "{http://www.sitemaps.org/schemas/sitemap/0.9}loc"
            )
        ]
        assert len(locs) == 11 and all(
            l.startswith("https://atelier.example/") and "/index.php" not in l for l in locs
        ), locs
        for loc in locs:
            path = loc.removeprefix("https://atelier.example")
            page = get(path)
            assert (
                f'rel="canonical" href="{loc}"' in page.text
                and "noindex" not in page.text
                and 'href="/index.php/' not in page.text
            ), path
            if path == "/":
                org = json.loads(re.search(r'application/ld\+json">(.*?)</script>', page.text)[1])
                assert org["name"] == "Jeni Rose Couture"
            else:
                assert f'rel="canonical" href="{loc}"' in get("/index.php" + path).text
        assert "noindex" in get("/cgv").text and "noindex" in get("/prestations/reparation").text
        assert s.get(url + "/prestations/repassage").status_code == 404
        assert get("/index.php?route=admin-login").headers["X-Robots-Tag"].startswith("noindex")
        assert get("/assets/css/public.css").headers["Content-Encoding"] == "gzip"
        form = get("/devis?service=retouches")
        assert 'action="/devis"' in form.text
        token = re.search(r'name="csrf" value="([^"]+)"', form.text)[1]
        payload = dict(
            csrf=token,
            name="Test",
            email="test@example.invalid",
            service=2,
            channel="email",
            notes="Test",
        )
        for file in [b"invalide", (site / "public/assets/images/atelier-hero-480.webp").read_bytes()]:
            r = s.post(
                url + "/devis",
                data=payload,
                files={"photos[]": ("test.webp", file, "image/webp")},
                allow_redirects=False,
                timeout=10,
            )
            if file == b"invalide":
                assert r.status_code in (200, 422), r.status_code
                payload["csrf"] = re.search(r'name="csrf" value="([^"]+)"', r.text)[1]
        assert r.status_code == 303 and r.headers["Location"] == "/devis", (r.status_code, r.text[:100])
        assert "noindex" in get("/devis").text
        print(
            "Production simulée OK, 11 URL, anciennes routes, devis, JSON-LD, cache, compression et exclusions"
        )
        php = ["php", "-d", "pdo_mysql.default_socket=" + sock]
        password = secrets.token_hex(16)
        call(
            *php,
            site / "bin/create-admin.php",
            "test@example.invalid",
            "Test",
            input=password + "\n",
            text=True,
        )
        assert (
            all(cookie.secure and cookie.has_nonstandard_attr("HttpOnly") for cookie in s.cookies)
            and len(s.cookies) > 0
        )

        def query(statement):
            return sp.check_output(
                ["mysql", "--no-defaults", "-N", "-B", "-S", sock, "-uroot", "qa", "-e", statement],
                env=dict(os.environ, MYSQL_PWD=db_password),
                text=True,
            ).strip()

        assert query("SELECT COUNT(*) FROM quote_attachments") == "1"
        assert query("SELECT COUNT(*) FROM quotes") == "1"
        scenarios = php + [site / "tests/scenarios.php"]
        call(*scenarios, "prepare")
        assert "Atelier fictif" in get("/a-propos").text
        # Les deux processus PHP attendent le même signal après connexion à MySQL.
        for action, expected in [("book", ["occupé", "ok"]), ("convert", ["1", "1"])]:
            workers = [
                sp.Popen(scenarios + [action, str(i)], stdout=sp.PIPE, text=True) for i in range(2)
            ]
            for _ in range(100):
                if all((root / f"ready{i}").exists() for i in range(2)):
                    break
                time.sleep(0.03)
            else:
                raise RuntimeError("Synchronisation")
            (root / "go").touch()
            results = [p.communicate(timeout=15)[0] for p in workers]
            assert all(p.returncode == 0 for p in workers) and sorted(results) == expected, results
            for f in ("ready0", "ready1", "go"):
                (root / f).unlink()
        call(*scenarios, "invoice")
        print("Réservation simultanée, conversion, prix, facture, archive et avoir OK")
        admin = "/index.php?route=admin"

        def csrf(page):
            return re.search(r'name="csrf" value="([^"]+)"', page.text)[1]

        def login():
            login_url = admin + "-login"
            r = s.post(
                url + login_url,
                data=dict(csrf=csrf(get(login_url)), email="test@example.invalid", password=password),
                timeout=8,
            )
            assert "admin-logout" in r.text, r.url

        login()
        for section in [
            "",
            "-catalogue",
            "-a-propos",
            "-demandes&view=agenda",
            "-clients",
            "-commandes",
            "-finances",
            "-notifications",
        ]:
            page = get(admin + section)
            assert "admin-logout" in page.text and "Fatal error" not in page.text, section
        for fmt, magic in [("csv", "text/csv"), ("pdf", "application/pdf")]:
            assert get(admin + "-finances&format=" + fmt).headers["Content-Type"].startswith(magic)
        links = []
        for section, pattern, magic in [
            ("-demandes&view=quotes&id=1", "view=photo", b"RIFF"),
            ("-finances&view=invoices&id=1", "format=pdf", b"%PDF-"),
        ]:
            page = get(admin + section)
            link = next(
                unescape(p)
                for p in re.findall('href="([^"]+)"', page.text)
                if pattern in p and "access=" in p
            )
            assert get(link).content.startswith(magic)
            links.append(link)

        def denied():
            for path in links + [admin + "-finances&format=csv", admin + "-clients"]:
                assert s.get(url + path, allow_redirects=False, timeout=5).status_code in (
                    302,
                    303,
                    403,
                    404,
                ), path.split("&")[0]

        s.post(url + admin + "-logout", data={"csrf": csrf(get(admin))}, timeout=5)
        denied()
        query(
            "INSERT INTO role_permissions SELECT r.id,p.id FROM roles r JOIN permissions p ON p.code='admin.access' WHERE r.code='employee'; UPDATE users SET role_id=(SELECT id FROM roles WHERE code='employee')"
        )
        login()
        denied()
        print("Connexion, modules, exports, déconnexion et restrictions OK")
        # Les opérations du profil ciblent uniquement le compte de la session.
        profile = admin + "-profil"
        avatar = admin + "-avatar"
        other = requests.Session()
        other.trust_env = False
        other.verify = s.verify
        assert other.get(url + avatar, allow_redirects=False, timeout=5).status_code == 303
        login_url = url + admin + "-login"
        def sign_in(email, secret):
            token = csrf(other.get(login_url, timeout=5))
            return other.post(login_url, data=dict(csrf=token, email=email, password=secret),
                              timeout=8, allow_redirects=False).status_code

        assert sign_in("test@example.invalid", password) == 303
        def change(action, expected=303, files=None, **fields):
            response = s.post(url + profile, files=files, timeout=8, allow_redirects=False,
                              data=dict(csrf=csrf(get(profile)), action=action, **fields))
            assert response.status_code == expected, (action, response.status_code)

        assert s.post(url + profile, data={"action":"name"}, timeout=5).status_code == 403
        query("INSERT INTO users(role_id,email,display_name,password_hash) "
              "SELECT role_id,'autre@example.invalid','Autre',password_hash FROM users WHERE id=1")
        change("email", 422, email="autre@example.invalid", current_password=password)
        change("name", 422, display_name="   ")
        change("name", display_name="Atelier & Test", user_id=2)
        assert "Atelier &amp; Test" in get(admin).text
        assert query("SELECT display_name FROM users WHERE id=2") == "Autre"
        change("avatar", 422, files={"avatar": ("x.png", b"invalide", "image/png")})
        sample = (site / "public/assets/images/atelier-hero-480.webp").read_bytes()
        change("avatar", files={"avatar": ("photo.webp", sample, "image/webp")})
        image = get(avatar)
        assert image.content.startswith(b"RIFF") and image.content != sample
        assert "no-store" in image.headers["Cache-Control"]
        assert sign_in("autre@example.invalid", password) == 303
        assert other.get(url + avatar + "&id=1", timeout=5).status_code == 404
        assert sign_in("test@example.invalid", password) == 303
        change("remove")
        assert s.get(url + avatar, timeout=5).status_code == 404
        new_email = "compte@example.invalid"
        change("email", 422, email=new_email, current_password="incorrect")
        change("email", email=new_email, current_password=password)
        assert other.get(url + admin, timeout=5, allow_redirects=False).status_code == 303
        assert sign_in(new_email, password) == 303
        updated = secrets.token_hex(18)
        change("password", 422, current_password=password, new_password=updated, confirmation="erreur")
        change("password", 422, current_password=password, new_password="court", confirmation="court")
        change("password", current_password=password, new_password=updated, confirmation=updated)
        assert new_email in get(profile).text
        assert other.get(url + admin, timeout=5, allow_redirects=False).status_code == 303
        assert sign_in(new_email, password) == 401
        assert sign_in(new_email, updated) == 303
        denied()
        print("Profil, photo privée, changement des identifiants et révocation des sessions OK")
        # Nouvelle série de connexions depuis la même IP dans la base éphémère.
        query("DELETE FROM login_attempts")
        team = admin + "-equipe"
        owner_password = secrets.token_hex(16)
        owner = "owner@example.invalid"
        call(*php, site / "bin/create-admin.php", owner, "Responsable",
             input=owner_password + "\n", text=True)
        for _ in range(2):
            call(*php, site / "bin/setup-team.php", owner)
        boss = requests.Session()
        boss.trust_env = False
        boss.verify = s.verify
        assert boss.post(login_url, data=dict(csrf=csrf(boss.get(login_url, timeout=5)),
                         email=owner, password=owner_password), allow_redirects=False, timeout=8).status_code == 303

        def manage(action, status=200, **fields):
            fields.setdefault("current_password", owner_password)
            response = boss.post(url + team, allow_redirects=False, timeout=8,
                                 data=dict(action=action, csrf=csrf(boss.get(url + team, timeout=5)), **fields))
            assert response.status_code == status, (action, response.status_code)
            return response.text

        assert boss.post(url + team, data={"action":"create"}, timeout=5).status_code == 403
        email = "membre@example.invalid"
        account = dict(email=email, name="Membre", role="team_admin")
        manage("create", 422, current_password="erreur", **account)
        manage("create", 422, **dict(account, role="super_admin"))
        manage("disable", 422, member=query("SELECT id FROM users WHERE email='owner@example.invalid'"))
        pattern = r'<code class="team-secret">([^<]+)'
        secret = re.search(pattern, manage("create", **account))[1]
        member = query("SELECT id FROM users WHERE email='membre@example.invalid'")
        manage("create", 422, **account)
        assert sign_in(email, secret) == 303
        home = other.get(url + admin, timeout=5)
        assert "admin-equipe" not in home.text
        for method in ("GET", "HEAD", "POST"):
            assert other.request(method, url + team, timeout=5, allow_redirects=False,
                                 data=dict(action="create", csrf=csrf(home), **account)).status_code == 403
        for role, allowed in [
            ("team_admin", range(6)), ("team_reception", [0]), ("team_workshop", [0,1,2]),
            ("team_content", [2,3]), ("team_finance", [4])
        ]:
            if role != "team_admin":
                manage("assign", 303, member=member, role=role)
                assert other.get(url + admin, timeout=5, allow_redirects=False).status_code == 303
                assert sign_in(email, secret) == 303
            for i, module in enumerate(["demandes","clients","catalogue","a-propos","finances","notifications","equipe"]):
                response = other.get(url + admin + "-" + module, timeout=5, allow_redirects=False)
                assert response.status_code == (200 if i in allowed else 403), (role, module, response.status_code)
        manage("disable", 303, member=member)
        assert other.get(url + admin, timeout=5, allow_redirects=False).status_code == 303
        assert sign_in(email, secret) == 401
        fresh = re.search(pattern, manage("enable", member=member))[1]
        assert sign_in(email, fresh) == 303
        assert re.search(pattern, manage("reset", member=member))[1] != fresh
        assert other.get(url + admin, timeout=5, allow_redirects=False).status_code == 303
        print("Équipe, cinq fonctions, restrictions et révocation des sessions OK")
        assert "désactivé" in sp.check_output(
            php + [site / "bin/send-notifications.php", "1"], text=True
        )
        # SMTP en boucle locale sans remise à un fournisseur.
        received = []

        class Sink(socketserver.StreamRequestHandler):
            def handle(self):
                self.connection.settimeout(8)
                self.wfile.write(b"220 localhost test\r\n")
                for line in self.rfile:
                    command = line.split()[0].upper()
                    if command == b"DATA":
                        self.wfile.write(b"354 go\r\n")
                        body = []
                        for chunk in self.rfile:
                            if chunk == b".\r\n":
                                received.append(b"".join(body))
                                break
                            body.append(chunk)
                    if command == b"QUIT":
                        self.wfile.write(b"221 bye\r\n")
                        return
                    self.wfile.write(b"250 OK\r\n")

        with socketserver.TCPServer(("127.0.0.1", 0), Sink) as sink:
            thread = threading.Thread(target=sink.serve_forever, daemon=True)
            thread.start()
            env = dict(
                os.environ,
                APP_ENV="local",
                MAIL_TRANSPORT="smtp",
                MAIL_HOST="127.0.0.1",
                MAIL_ENCRYPTION="none",
                MAIL_PORT=str(sink.server_address[1]),
                MAIL_FROM="atelier@example.invalid",
            )
            try:
                call(*php, site / "bin/send-notifications.php", "1", env=env, timeout=20)
            finally:
                sink.shutdown()
                thread.join()
        assert (
            len(received) == 1
            and b"@example.invalid" in received[0]
            and query("SELECT COUNT(*) FROM notifications WHERE status='sent'") == "1"
        )
        print("SMTP local OK")
        # Sauvegarde chiffrée et restauration dans une autre base jetable.
        home = root / "keys"
        home.mkdir(mode=0o700)
        env = dict(os.environ, GNUPGHOME=str(home))

        def gpg(*args):
            return sp.check_output(["gpg", "--batch", *args], env=env, timeout=30)

        cfg = root / "client.cnf"
        cfg.write_text(f"[client]\nuser=root\npassword={db_password}\nsocket={sock}\n")
        cfg.chmod(0o600)
        try:
            gpg(
                "--pinentry-mode",
                "loopback",
                "--passphrase",
                "",
                "--quick-generate-key",
                "QA <qa@example.invalid>",
                "rsa2048",
                "encrypt",
                "1d",
            )
            fingerprint = next(
                l.split(":")[9]
                for l in gpg("--with-colons", "--list-keys").decode().splitlines()
                if l.startswith("fpr:")
            )
            archive = sp.check_output(
                ["bash", site / "bin/backup-mysql.sh", cfg, "qa", root, fingerprint], env=env, text=True
            ).strip()
            data = gzip.decompress(gpg("--decrypt", archive))
            query("CREATE DATABASE restored CHARACTER SET utf8mb4")
            call("mysql", "--defaults-file=" + str(cfg), "restored", input=data)
            for table, field in [("invoices", "pdf"), ("quote_attachments", "photo_webp")]:
                hashes = f"SELECT id,SHA2({field},256) FROM "
                assert query(hashes + table + " ORDER BY id") == query(
                    hashes + "restored." + table + " ORDER BY id"
                )
            for table in query("SHOW TABLES").splitlines():
                assert re.fullmatch("[a-z_0-9]+", table)
                assert query(f"SELECT COUNT(*) FROM {table}") == query(
                    f"SELECT COUNT(*) FROM restored.{table}"
                )
            print("Sauvegarde et restauration des PDF et photos OK")
        finally:
            call("gpgconf", "--kill", "all", env=env)
    finally:
        if apache:
            apache.terminate()
            apache.wait(timeout=5)
        mysql.terminate()
        mysql.wait(timeout=10)
