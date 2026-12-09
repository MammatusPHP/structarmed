<?php

declare(strict_types=1);

namespace App;

final readonly class MirrorFacade
{
    public function __construct(private Mirror $mirror)
    {
    }

    public function place(string $path, string $file): void
    {
        $this->mirror->place($path, $file);
    }
}
