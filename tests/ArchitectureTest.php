<?php

declare(strict_types=1);

namespace Mammatus\Tests\StructArmed;

use Mammatus\StructArmed\Architecture;
use PHPUnit\Framework\Attributes\Test;
use WyriHaximus\TestUtilities\TestCase;

final class ArchitectureTest extends TestCase
{
    #[Test]
    public function hexagonal(): void
    {
        self::assertSame(
            [
                'application.may_only_reach_out_through_ports: Class [App\Application\BuildFetcher] in layer [Application] must not use [App\Infrastructure\HttpLatestBuilds]',
                'application.may_only_reach_out_through_ports: Class [App\Application\PrepareBuild] in layer [Application] must not use [App\Domain\Build]',
                'application.may_only_reach_out_through_ports: Interface [App\Application\LatestBuilds] in layer [Application] must not use [App\Domain\Build]',
                'infrastructure.may_not_contain_crons: Class [App\Infrastructure\PurgeCache] must not implement interface [Mammatus\Cron\Contracts\Action]',
                'infrastructure.may_not_contain_messages: Class [App\Infrastructure\WarmCache] must not implement interface [Mammatus\Queue\Contracts\Work]',
                'infrastructure.may_not_contain_workers: Class [App\Infrastructure\CacheWarmer] must not implement interface [Mammatus\Queue\Contracts\Worker]',
                'source.may_not_call_assert: Class [App\Infrastructure\Environment] must not call function [assert()]',
                'source.may_not_call_getenv: Class [App\Infrastructure\Environment] must not call function [getenv()]',
                'source.may_not_contain_proxies: Class [App\Application\RefreshBuilds] must do more than pass its calls on to [App\Application\Builds], which can take its place',
                'source.may_not_depend_on_entry_point: Class [App\Application\Scheduler] must not depend on entry point [App\Application\SyncBuilds]: send it work, or move what both need to another class',
                'source.may_not_exit: Class [App\Infrastructure\Environment] must not use language construct [exit]',
                'source.may_not_use_superglobals: Class [App\Infrastructure\Environment] must not access superglobals directly ($_SERVER)',
                'source.must_be_in_a_layer: Class [App\Domain\Download] in layer [Elsewhere] must not use [React\Http\Browser]',
                'source.must_be_in_a_layer: Class [App\Kernel] in layer [Elsewhere] must not use [App\Infrastructure\HttpLatestBuilds]',
                'source.must_match_psr4: Class [App\Elsewhere\Misplaced] must match PSR-4 class [App\Domain\Misplaced]',
                'source.must_name_crons_after_what_they_do: Class [App\Application\CleanUpCron] implementing [Mammatus\Cron\Contracts\Action] must have a name like [SyncBuilds], matching /(?<!Cron)$/',
                'source.must_name_workers_after_who_does_the_work: Class [App\Application\ResizeWorker] implementing [Mammatus\Queue\Contracts\Worker] must have a name like [DirectoryResolver], matching /(?<!Work|Consum|Handl)[eo]r$/',
                'source.must_pair_consumer_with_worker: Class [App\Application\Resizer] must carry #[Mammatus\Queue\Attributes\Consumer] and implement [Mammatus\Queue\Contracts\Worker], or neither',
                'source.must_pair_cron_with_action: Class [App\Application\Orphan] must carry #[Mammatus\Cron\Attributes\Cron] and implement [Mammatus\Cron\Contracts\Action], or neither',
                'tests.may_not_call_assert: Class [App\Tests\BuildCase] must not call function [assert()]',
                'tests.may_not_extend_phpunit: Class [App\Tests\BuildCase] must not extend class [PHPUnit\Framework\TestCase]',
                'tests.must_match_psr4: Class [App\Tests\Elsewhere\Misplaced] must match PSR-4 class [App\Tests\Misplaced]',
            ],
            Analyse::fixture('App', Architecture::hexagonal()),
        );
    }

    #[Test]
    public function hexagonalWithDDD(): void
    {
        self::assertSame(
            [
                'application.may_only_reach_out_through_ports: Class [App\Application\BuildFetcher] in layer [Application] must not use [App\Infrastructure\HttpLatestBuilds]',
                'domain.may_only_use_itself: Class [App\Domain\Download] in layer [Domain] must not use [React\Http\Browser]',
                'infrastructure.may_not_contain_crons: Class [App\Infrastructure\PurgeCache] must not implement interface [Mammatus\Cron\Contracts\Action]',
                'infrastructure.may_not_contain_messages: Class [App\Infrastructure\WarmCache] must not implement interface [Mammatus\Queue\Contracts\Work]',
                'infrastructure.may_not_contain_workers: Class [App\Infrastructure\CacheWarmer] must not implement interface [Mammatus\Queue\Contracts\Worker]',
                'source.may_not_call_assert: Class [App\Infrastructure\Environment] must not call function [assert()]',
                'source.may_not_call_getenv: Class [App\Infrastructure\Environment] must not call function [getenv()]',
                'source.may_not_contain_proxies: Class [App\Application\RefreshBuilds] must do more than pass its calls on to [App\Application\Builds], which can take its place',
                'source.may_not_depend_on_entry_point: Class [App\Application\Scheduler] must not depend on entry point [App\Application\SyncBuilds]: send it work, or move what both need to another class',
                'source.may_not_exit: Class [App\Infrastructure\Environment] must not use language construct [exit]',
                'source.may_not_use_superglobals: Class [App\Infrastructure\Environment] must not access superglobals directly ($_SERVER)',
                'source.must_be_in_a_layer: Class [App\Kernel] in layer [Elsewhere] must not use [App\Infrastructure\HttpLatestBuilds]',
                'source.must_match_psr4: Class [App\Elsewhere\Misplaced] must match PSR-4 class [App\Domain\Misplaced]',
                'source.must_name_crons_after_what_they_do: Class [App\Application\CleanUpCron] implementing [Mammatus\Cron\Contracts\Action] must have a name like [SyncBuilds], matching /(?<!Cron)$/',
                'source.must_name_workers_after_who_does_the_work: Class [App\Application\ResizeWorker] implementing [Mammatus\Queue\Contracts\Worker] must have a name like [DirectoryResolver], matching /(?<!Work|Consum|Handl)[eo]r$/',
                'source.must_pair_consumer_with_worker: Class [App\Application\Resizer] must carry #[Mammatus\Queue\Attributes\Consumer] and implement [Mammatus\Queue\Contracts\Worker], or neither',
                'source.must_pair_cron_with_action: Class [App\Application\Orphan] must carry #[Mammatus\Cron\Attributes\Cron] and implement [Mammatus\Cron\Contracts\Action], or neither',
                'tests.may_not_call_assert: Class [App\Tests\BuildCase] must not call function [assert()]',
                'tests.may_not_extend_phpunit: Class [App\Tests\BuildCase] must not extend class [PHPUnit\Framework\TestCase]',
                'tests.must_match_psr4: Class [App\Tests\Elsewhere\Misplaced] must match PSR-4 class [App\Tests\Misplaced]',
            ],
            Analyse::fixture('App', Architecture::hexagonalWithDDD()),
        );
    }

    #[Test]
    public function DDD(): void
    {
        self::assertSame(
            [
                'domain.may_only_use_itself: Class [App\Domain\Download] in layer [Domain] must not use [React\Http\Browser]',
                'source.may_not_call_assert: Class [App\Infrastructure\Environment] must not call function [assert()]',
                'source.may_not_call_getenv: Class [App\Infrastructure\Environment] must not call function [getenv()]',
                'source.may_not_contain_proxies: Class [App\Application\RefreshBuilds] must do more than pass its calls on to [App\Application\Builds], which can take its place',
                'source.may_not_depend_on_entry_point: Class [App\Application\Scheduler] must not depend on entry point [App\Application\SyncBuilds]: send it work, or move what both need to another class',
                'source.may_not_exit: Class [App\Infrastructure\Environment] must not use language construct [exit]',
                'source.may_not_use_superglobals: Class [App\Infrastructure\Environment] must not access superglobals directly ($_SERVER)',
                'source.must_match_psr4: Class [App\Elsewhere\Misplaced] must match PSR-4 class [App\Domain\Misplaced]',
                'source.must_name_crons_after_what_they_do: Class [App\Application\CleanUpCron] implementing [Mammatus\Cron\Contracts\Action] must have a name like [SyncBuilds], matching /(?<!Cron)$/',
                'source.must_name_workers_after_who_does_the_work: Class [App\Application\ResizeWorker] implementing [Mammatus\Queue\Contracts\Worker] must have a name like [DirectoryResolver], matching /(?<!Work|Consum|Handl)[eo]r$/',
                'source.must_pair_consumer_with_worker: Class [App\Application\Resizer] must carry #[Mammatus\Queue\Attributes\Consumer] and implement [Mammatus\Queue\Contracts\Worker], or neither',
                'source.must_pair_cron_with_action: Class [App\Application\Orphan] must carry #[Mammatus\Cron\Attributes\Cron] and implement [Mammatus\Cron\Contracts\Action], or neither',
                'tests.may_not_call_assert: Class [App\Tests\BuildCase] must not call function [assert()]',
                'tests.may_not_extend_phpunit: Class [App\Tests\BuildCase] must not extend class [PHPUnit\Framework\TestCase]',
                'tests.must_match_psr4: Class [App\Tests\Elsewhere\Misplaced] must match PSR-4 class [App\Tests\Misplaced]',
            ],
            Analyse::fixture('App', Architecture::DDD()),
        );
    }
}
