<?php

declare(strict_types=1);

namespace Mammatus\Tests\StructArmed\Rules;

use Boundwize\StructArmed\Architecture;
use Mammatus\StructArmed\Rules\MayNotDependOnEntryPointRule;
use Mammatus\Tests\StructArmed\Analyse;
use PHPUnit\Framework\Attributes\Test;
use WyriHaximus\TestUtilities\TestCase;

final class MayNotDependOnEntryPointRuleTest extends TestCase
{
    #[Test]
    public function onlyMammatusMayCallEntryPoints(): void
    {
        self::assertSame(
            [
                'entry_points: Class [App\\Directory] must not depend on entry point [App\\FileDownloader]: send it work, or move what both need to another class',
                'entry_points: Class [App\\Scheduler] must not depend on entry point [App\\SyncBuilds]: send it work, or move what both need to another class',
                'entry_points: Interface [App\\DownloaderFactory] must not depend on entry point [App\\FileDownloader]: send it work, or move what both need to another class',
            ],
            Analyse::fixture('MayNotDependOnEntryPoint', Architecture::define()
                ->layer('Source', 'src/')
                ->rule('entry_points', new MayNotDependOnEntryPointRule('Source'))),
        );
    }
}
