<?php

declare(strict_types=1);

namespace App\Domain;

use PDO;

final readonly class Database
{
    public function __construct(private PDO $pdo)
    {
    }
}
