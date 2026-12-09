<?php

declare(strict_types=1);

namespace App;

use Mammatus\Queue\Contracts\Producer;

final readonly class SyncBuilds
{
    public function __construct(private LatestBuilds $builds, private Producer $producer)
    {
    }

    public function sync(): void
    {
        foreach ($this->builds->all() as $build) {
            $this->producer->send(new PrepareBuild($build));
        }
    }
}
