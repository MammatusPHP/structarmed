<?php

declare(strict_types=1);

namespace App\Tests;

use App\Domain\Hash;
use WyriHaximus\TestUtilities\TestCase;

final class HashCase extends TestCase
{
    public function testValue(): void
    {
        self::assertSame('abc', new Hash('abc')->value);
    }
}
