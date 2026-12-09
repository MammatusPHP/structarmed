<?php

declare(strict_types=1);

namespace Mammatus\Tests\StructArmed\Rules;

use Boundwize\StructArmed\Architecture;
use Mammatus\StructArmed\Rules\MayNotBeProxyRule;
use Mammatus\Tests\StructArmed\Analyse;
use PHPUnit\Framework\Attributes\Test;
use WyriHaximus\TestUtilities\TestCase;

final class MayNotBeProxyRuleTest extends TestCase
{
    #[Test]
    public function classesMustDoMoreThanPassTheirCallsOn(): void
    {
        self::assertSame(
            [
                'proxies: Class [App\\CachedBuilds] must do more than pass its calls on to [App\\LatestBuilds], which can take its place',
                'proxies: Class [App\\SyncBuildsCron] must do more than pass its calls on to [App\\SyncBuilds], which can take its place',
            ],
            Analyse::fixture('MayNotBeProxy', Architecture::define()
                ->layer('Source', 'src/')
                ->layer('Other', 'other/')
                ->rule('proxies', new MayNotBeProxyRule('Source'))),
        );
    }
}
