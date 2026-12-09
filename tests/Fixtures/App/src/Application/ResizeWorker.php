<?php

declare(strict_types=1);

namespace App\Application;

use Mammatus\Queue\Attributes\Consumer;
use Mammatus\Queue\Contracts\Worker;

#[Consumer('resize', 'resize', PrepareBuild::class, 8)]
final readonly class ResizeWorker implements Worker
{
}
