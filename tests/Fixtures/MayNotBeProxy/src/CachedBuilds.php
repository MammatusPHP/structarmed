<?php

declare(strict_types=1);

namespace App;

use Stringable;

final readonly class CachedBuilds implements Stringable
{
    public function __construct(private LatestBuilds $builds)
    {
    }

    public static function empty(): self
    {
        return new self(new LatestBuilds());
    }

    /** @return list<string> */
    public function all(): array
    {
        return $this->builds->all();
    }

    public function count(): int
    {
        return $this->builds->count();
    }

    public function __toString(): string
    {
        return 'cached';
    }

    private function reset(): void
    {
    }
}
