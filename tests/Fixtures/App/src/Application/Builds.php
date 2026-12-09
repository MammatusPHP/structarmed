<?php

declare(strict_types=1);

namespace App\Application;

final readonly class Builds
{
    public function __construct(private LatestBuilds $builds)
    {
    }

    public function refresh(): void
    {
        foreach ($this->builds->all() as $build) {
            echo $build->hash->value;
        }
    }
}
