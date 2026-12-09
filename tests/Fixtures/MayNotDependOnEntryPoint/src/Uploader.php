<?php

declare(strict_types=1);

namespace App;

use Mammatus\Queue\Contracts\Producer;

final readonly class Uploader
{
    public function __construct(private Producer $producer)
    {
    }

    public function download(string $path): void
    {
        $this->producer->send(new DownloadFile($path));
    }
}
