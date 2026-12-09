<?php

declare(strict_types=1);

namespace App;

use Mammatus\Cron\Contracts\Action;

final readonly class SyncBuildsCron implements Action
{
    public function perform(): void
    {
    }
}
