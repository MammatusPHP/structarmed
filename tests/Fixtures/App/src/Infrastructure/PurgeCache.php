<?php

declare(strict_types=1);

namespace App\Infrastructure;

use Mammatus\Cron\Attributes\Cron;
use Mammatus\Cron\Contracts\Action;

#[Cron('purge-cache', 300, '13 * * * *')]
final readonly class PurgeCache implements Action
{
    public function perform(): void
    {
    }
}
