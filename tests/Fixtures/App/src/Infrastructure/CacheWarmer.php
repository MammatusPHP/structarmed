<?php

declare(strict_types=1);

namespace App\Infrastructure;

use Mammatus\Queue\Attributes\Consumer;
use Mammatus\Queue\Contracts\Worker;

#[Consumer('warm-cache', 'warm-cache', WarmCache::class, 8)]
final readonly class CacheWarmer implements Worker
{
}
