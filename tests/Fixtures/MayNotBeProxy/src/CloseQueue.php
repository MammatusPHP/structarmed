<?php

declare(strict_types=1);

namespace App;

use Mammatus\Queue\Contracts\Producer;

final readonly class CloseQueue
{
    public function __construct(private Producer $producer)
    {
    }

    public function shutdown(PrepareBuild $build): void
    {
        $this->producer->send($build);
    }
}
