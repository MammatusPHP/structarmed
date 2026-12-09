<?php

declare(strict_types=1);

namespace App;

final readonly class Scheduler
{
    public function run(): void
    {
        SyncBuilds::create()->perform();
    }
}
