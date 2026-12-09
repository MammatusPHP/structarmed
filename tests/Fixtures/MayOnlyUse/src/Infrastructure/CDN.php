<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Application\BuildPreparer;
use App\Domain\Build;
use PDO;
use PhpParser\NodeFinder;

use function unlink;

final readonly class CDN
{
    public function __construct(private PDO $pdo, private NodeFinder $finder, private BuildPreparer $preparer)
    {
    }

    public function purge(Build $build): void
    {
        unlink($build->name());
    }
}
