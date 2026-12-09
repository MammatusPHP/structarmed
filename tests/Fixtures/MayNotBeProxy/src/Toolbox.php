<?php

declare(strict_types=1);

namespace App;

final readonly class Toolbox
{
    public function __construct(private LatestBuilds $builds, private Filesystem $filesystem)
    {
    }

    /** @return list<string> */
    public function all(): array
    {
        return $this->builds->all();
    }

    public function copy(string $from, string $to): void
    {
        $this->filesystem->copy($from, $to);
    }
}
