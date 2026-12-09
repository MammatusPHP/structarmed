<?php

declare(strict_types=1);

namespace App\Application;

use App\Domain\Build;

interface LatestBuilds
{
    /** @return iterable<Build> */
    public function all(): iterable;
}
