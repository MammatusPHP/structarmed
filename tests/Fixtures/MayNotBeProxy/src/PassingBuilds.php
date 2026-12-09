<?php

declare(strict_types=1);

namespace App;

final readonly class PassingBuilds
{
    public function count(LatestBuilds $builds): int
    {
        return $builds->count();
    }
}
