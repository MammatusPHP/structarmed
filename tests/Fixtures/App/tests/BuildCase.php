<?php

declare(strict_types=1);

namespace App\Tests;

use App\Domain\Build;
use App\Domain\Hash;
use PHPUnit\Framework\TestCase;

use function assert;

final class BuildCase extends TestCase
{
    public function testHash(): void
    {
        assert(new Build(new Hash('abc'))->hash->value === 'abc');
    }
}
