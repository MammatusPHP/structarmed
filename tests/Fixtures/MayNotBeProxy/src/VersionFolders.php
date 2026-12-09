<?php

declare(strict_types=1);

namespace App;

final readonly class VersionFolders implements Mirror
{
    public function __construct(private Filesystem $filesystem)
    {
    }

    public function place(string $path, string $file): void
    {
        $this->filesystem->copy($file, '/output/' . $path);
    }
}
