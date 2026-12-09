<?php

declare(strict_types=1);

namespace App\Application;

use PhpParser\NodeFinder;

final readonly class FinderPreparer
{
    public function __construct(private NodeFinder $finder)
    {
    }
}
