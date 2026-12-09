<?php

declare(strict_types=1);

namespace App\Application;

use Mammatus\Cron\Attributes\Cron;
use Mammatus\Cron\Contracts\Action;

#[Cron('clean-up', 300, '13 * * * *')]
final readonly class CleanUpCron implements Action
{
    public function perform(): void
    {
    }
}
