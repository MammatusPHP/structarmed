<?php

declare(strict_types=1);

namespace App\Domain;

use function unlink;

final readonly class Cleaner
{
    public function clean(string $file): void
    {
        unlink($file);
    }
}
