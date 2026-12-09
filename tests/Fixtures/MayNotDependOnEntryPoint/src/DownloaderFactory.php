<?php

declare(strict_types=1);

namespace App;

interface DownloaderFactory
{
    public function create(): FileDownloader;
}
