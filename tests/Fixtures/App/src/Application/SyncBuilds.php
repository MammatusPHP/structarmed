<?php

declare(strict_types=1);

namespace App\Application;

use Mammatus\Cron\Attributes\Cron;
use Mammatus\Cron\Contracts\Action;
use Mammatus\Queue\Contracts\Producer;

#[Cron('sync-builds', 300, '13 * * * *')]
final readonly class SyncBuilds implements Action
{
    public function __construct(private LatestBuilds $builds, private Producer $producer)
    {
    }

    public function perform(): void
    {
        foreach ($this->builds->all() as $build) {
            $this->producer->send(new PrepareBuild($build));
        }
    }
}
