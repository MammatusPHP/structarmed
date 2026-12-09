<?php

declare(strict_types=1);

namespace App;

final readonly class Counter
{
    public function __construct(private LatestBuilds $builds)
    {
    }

    public function count(): int
    {
        $count = $this->builds->count();

        return $count;
    }
}
