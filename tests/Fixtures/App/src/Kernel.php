<?php

declare(strict_types=1);

namespace App;

use App\Infrastructure\HttpLatestBuilds;

final readonly class Kernel
{
    public function __construct(private HttpLatestBuilds $builds)
    {
    }
}
