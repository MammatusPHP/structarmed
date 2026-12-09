<?php

declare(strict_types=1);

namespace App;

final readonly class NullableBuilds
{
    public function __construct(private LatestBuilds|null $builds)
    {
    }

    public function count(): int
    {
        return $this->builds->count();
    }
}
