<?php

declare(strict_types=1);

namespace Other;

use App\LatestBuilds;

final readonly class OtherProxy
{
    public function __construct(private LatestBuilds $builds)
    {
    }

    public function count(): int
    {
        return $this->builds->count();
    }
}
