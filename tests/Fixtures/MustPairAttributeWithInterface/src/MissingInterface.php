<?php

declare(strict_types=1);

namespace App;

use Mammatus\Cron\Attributes\Cron;

#[Cron('missing-interface', 300, '13 * * * *')]
final readonly class MissingInterface
{
    public function perform(): void
    {
    }
}
