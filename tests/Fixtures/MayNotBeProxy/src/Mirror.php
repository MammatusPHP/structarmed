<?php

declare(strict_types=1);

namespace App;

interface Mirror
{
    public function place(string $path, string $file): void;
}
