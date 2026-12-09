<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Application\LatestBuilds;
use App\Domain\Build;
use App\Domain\Hash;
use React\Http\Browser;

final readonly class HttpLatestBuilds implements LatestBuilds
{
    public function __construct(private Browser $browser)
    {
    }

    /** @return iterable<Build> */
    public function all(): iterable
    {
        yield new Build(new Hash((string) $this->browser->get('https://example.com/builds')));
    }
}
