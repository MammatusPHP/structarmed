<?php

declare(strict_types=1);

namespace App;

use Mammatus\Queue\Attributes\Consumer;
use Mammatus\Queue\Contracts\Worker;

#[Consumer('download', 'download', DownloadFile::class, 8)]
final readonly class FileDownloader implements Worker
{
    public function handle(DownloadFile $work): void
    {
    }
}
