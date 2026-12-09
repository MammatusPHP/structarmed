<?php

declare(strict_types=1);

namespace App\Infrastructure;

use function copy;

final readonly class Copier
{
    public function copy(string $from, string $to): void
    {
        copy($from, $to);
    }
}
