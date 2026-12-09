<?php

declare(strict_types=1);

namespace App\Application;

use App\Infrastructure\HttpLatestBuilds;

final readonly class BuildFetcher
{
    public function __construct(private HttpLatestBuilds $builds)
    {
    }
}
