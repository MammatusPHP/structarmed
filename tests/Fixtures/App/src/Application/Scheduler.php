<?php

declare(strict_types=1);

namespace App\Application;

final readonly class Scheduler
{
    public function __construct(private SyncBuilds $syncBuilds)
    {
    }

    public function schedule(): void
    {
        $this->syncBuilds->perform();
        $this->syncBuilds->perform();
    }
}
