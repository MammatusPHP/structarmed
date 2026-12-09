<?php

declare(strict_types=1);

namespace App;

use Mammatus\Cron\Attributes\Cron;
use Mammatus\Cron\Contracts\Action;

#[Cron('sync-builds', 300, '13 * * * *')]
final readonly class SyncBuilds implements Action
{
    public static function create(): self
    {
        return new self();
    }

    public function perform(): void
    {
    }
}
