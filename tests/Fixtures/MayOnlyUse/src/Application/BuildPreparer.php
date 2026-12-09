<?php

declare(strict_types=1);

namespace App\Application;

use App\Domain\Build;
use PhpParser\Node;
use PhpParser\Node\Stmt;

final readonly class BuildPreparer
{
    public function __construct(private Build $build, private Node $node, private Stmt $statement)
    {
    }
}
