<?php

declare(strict_types=1);

namespace App\Infrastructure;

use function assert;
use function getenv;
use function is_string;

final readonly class Environment
{
    public function get(string $name): string
    {
        $value = getenv($name);
        assert(is_string($value));

        if ($value === '') {
            exit(1);
        }

        return $_SERVER[$name] ?? $value;
    }
}
