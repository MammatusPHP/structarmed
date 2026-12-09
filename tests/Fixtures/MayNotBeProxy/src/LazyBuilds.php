<?php

declare(strict_types=1);

namespace App;

final class LazyBuilds
{
    public LatestBuilds $builds;

    public function count(): int
    {
        return $this->builds->count();
    }
}
