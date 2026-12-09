<?php

declare(strict_types=1);

namespace App\Application;

use Mammatus\Cron\Attributes\Cron;

#[Cron('orphan', 300, '13 * * * *')]
final readonly class Orphan
{
}
