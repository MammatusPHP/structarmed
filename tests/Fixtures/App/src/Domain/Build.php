<?php

declare(strict_types=1);

namespace App\Domain;

final readonly class Build
{
    public function __construct(public Hash $hash)
    {
    }
}
