<?php

declare(strict_types=1);

namespace App;

use Mammatus\Cron\Attributes\Cron;

#[Cron('abstract', 300, '13 * * * *')]
abstract class AbstractCron
{
}
