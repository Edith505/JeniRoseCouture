<?php

declare(strict_types=1);

namespace App\Requests;

use DomainException;

final class FieldError extends DomainException
{
    public function __construct(public readonly string $field, string $message)
    {
        parent::__construct($message);
    }
}
