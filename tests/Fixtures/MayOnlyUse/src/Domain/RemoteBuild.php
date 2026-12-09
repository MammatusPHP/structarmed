<?php

declare(strict_types=1);

namespace App\Domain;

use PhpParser\NodeFinder;

final readonly class RemoteBuild
{
    public function __construct(private NodeFinder $finder)
    {
    }
}
