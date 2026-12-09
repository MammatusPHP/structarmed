<?php

declare(strict_types=1);

namespace App;

final readonly class DynamicBuilds
{
    public function __construct(private LatestBuilds $builds)
    {
    }

    public function count(): int
    {
        return $this->{'builds'}->count();
    }
}
