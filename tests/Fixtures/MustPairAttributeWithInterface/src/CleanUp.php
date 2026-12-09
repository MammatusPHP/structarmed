<?php

declare(strict_types=1);

namespace App;

use Mammatus\Cron\Attributes\Cron;
use Mammatus\Cron\Contracts\Action;
use Mammatus\Tests\StructArmed\SplitOut;

#[Cron('clean-up', 300, '13 * * * *')]
#[SplitOut]
final readonly class CleanUp implements Action
{
    public function perform(): void
    {
    }
}
