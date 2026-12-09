<?php

declare(strict_types=1);

namespace App\Domain;

use React\Http\Browser;

final readonly class Download
{
    public function __construct(private Browser $browser)
    {
    }
}
