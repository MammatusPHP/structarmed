<?php

declare(strict_types=1);

namespace App;

use Mammatus\Queue\Contracts\Worker;
use Mammatus\Tests\StructArmed\SplitOut;

#[SplitOut]
final readonly class FileDownloader implements Worker
{
}
