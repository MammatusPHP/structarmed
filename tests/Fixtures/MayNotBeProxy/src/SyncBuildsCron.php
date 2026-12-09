<?php

declare(strict_types=1);

namespace App;

use Mammatus\Cron\Attributes\Cron;
use Mammatus\Cron\Contracts\Action;

#[Cron('sync-builds', 300, '13 * * * *')]
final readonly class SyncBuildsCron implements Action
{
    public function __construct(private SyncBuilds $syncBuilds)
    {
    }

    public function perform(): void
    {
        $this->syncBuilds->sync();
    }
}
