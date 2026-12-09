<?php

declare(strict_types=1);

namespace App;

use Mammatus\Queue\Contracts\Work;

final readonly class PrepareBuild implements Work
{
    public function __construct(public string $build)
    {
    }
}
