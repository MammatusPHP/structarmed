<?php

declare(strict_types=1);

namespace App\Application;

use App\Infrastructure\CDN;

final readonly class CdnPreparer
{
    public function __construct(private CDN $cdn)
    {
    }
}
