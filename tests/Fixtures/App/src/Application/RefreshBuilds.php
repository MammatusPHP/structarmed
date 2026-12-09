<?php

declare(strict_types=1);

namespace App\Application;

use Mammatus\Cron\Attributes\Cron;
use Mammatus\Cron\Contracts\Action;

#[Cron('refresh-builds', 300, '13 * * * *')]
final readonly class RefreshBuilds implements Action
{
    public function __construct(private Builds $builds)
    {
    }

    public function perform(): void
    {
        $this->builds->refresh();
    }
}
