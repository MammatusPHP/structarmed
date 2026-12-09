<?php

declare(strict_types=1);

namespace App\Domain;

use DateTimeImmutable;
use Random\Engine;
use Random\Randomizer;

use function strtolower;

final readonly class Build
{
    public function __construct(private Hash $hash, private DateTimeImmutable $releasedAt, private Engine $engine)
    {
    }

    public function name(): string
    {
        return new Randomizer($this->engine)->getBytes(1) . strtolower($this->hash->value) . $this->releasedAt->format('Y') . slug($this->hash->value);
    }
}
