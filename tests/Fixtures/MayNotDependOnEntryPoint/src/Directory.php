<?php

declare(strict_types=1);

namespace App;

final readonly class Directory
{
    public function __construct(private FileDownloader $downloader)
    {
    }

    public function download(string $path): void
    {
        $this->downloader->handle(new DownloadFile($path));
    }
}
