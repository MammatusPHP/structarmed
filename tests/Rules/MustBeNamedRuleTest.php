<?php

declare(strict_types=1);

namespace Mammatus\Tests\StructArmed\Rules;

use Boundwize\StructArmed\Architecture;
use Mammatus\Cron\Contracts\Action;
use Mammatus\Queue\Contracts\Worker;
use Mammatus\StructArmed\Rules\MustBeNamedRule;
use Mammatus\Tests\StructArmed\Analyse;
use PHPUnit\Framework\Attributes\Test;
use WyriHaximus\TestUtilities\TestCase;

final class MustBeNamedRuleTest extends TestCase
{
    #[Test]
    public function classesMustBeNamedAfterWhatTheyDo(): void
    {
        self::assertSame(
            [
                'crons: Class [App\\SyncBuildsCron] implementing [Mammatus\\Cron\\Contracts\\Action] must have a name like [SyncBuilds], matching /(?<!Cron)$/',
                'workers: Class [App\\BuildConsumer] implementing [Mammatus\\Queue\\Contracts\\Worker] must have a name like [DirectoryResolver], matching /(?<!Work|Consum|Handl)[eo]r$/',
                'workers: Class [App\\BuildHandler] implementing [Mammatus\\Queue\\Contracts\\Worker] must have a name like [DirectoryResolver], matching /(?<!Work|Consum|Handl)[eo]r$/',
                'workers: Class [App\\ResolveDirectoryWorker] implementing [Mammatus\\Queue\\Contracts\\Worker] must have a name like [DirectoryResolver], matching /(?<!Work|Consum|Handl)[eo]r$/',
                'workers: Class [App\\ResolveDirectory] implementing [Mammatus\\Queue\\Contracts\\Worker] must have a name like [DirectoryResolver], matching /(?<!Work|Consum|Handl)[eo]r$/',
            ],
            Analyse::fixture('MustBeNamed', Architecture::define()
                ->layer('Source', 'src/')
                ->rule('crons', new MustBeNamedRule('Source', Action::class, '/(?<!Cron)$/', 'SyncBuilds'))
                ->rule('workers', new MustBeNamedRule('Source', Worker::class, '/(?<!Work|Consum|Handl)[eo]r$/', 'DirectoryResolver'))),
        );
    }
}
