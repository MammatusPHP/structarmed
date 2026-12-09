<?php

declare(strict_types=1);

namespace App\Application;

use App\Domain\Build;
use EventSauce\ObjectHydrator\MapFrom;
use Mammatus\Queue\Contracts\Work;

final readonly class PrepareBuild implements Work
{
    public function __construct(#[MapFrom('build')] public Build $build)
    {
    }
}
