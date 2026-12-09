<?php

declare(strict_types=1);

namespace App;

final readonly class Reminder
{
    public function __construct(public string $text)
    {
    }
}
