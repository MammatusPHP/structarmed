<?php

declare(strict_types=1);

namespace Mammatus\StructArmed;

use Boundwize\StructArmed\Architecture;
use Boundwize\StructArmed\Preset\PresetInterface;
use Boundwize\StructArmed\Rule\Rules\Class_\MayNotExtendClassRule;
use Boundwize\StructArmed\Rule\Rules\Composer\Psr4NamespaceRule;
use Boundwize\StructArmed\Rule\Rules\Usage\MayNotCallFunctionRule;
use Boundwize\StructArmed\Rule\Rules\Usage\MayNotUseLanguageConstructRule;
use Boundwize\StructArmed\Rule\Rules\Usage\MayNotUseSuperglobalsRule;
use Mammatus\Cron\Attributes\Cron;
use Mammatus\Cron\Contracts\Action;
use Mammatus\Queue\Attributes\Consumer;
use Mammatus\Queue\Contracts\Worker;
use Mammatus\StructArmed\Rules\MayNotBeProxyRule;
use Mammatus\StructArmed\Rules\MayNotDependOnEntryPointRule;
use Mammatus\StructArmed\Rules\MustBeNamedRule;
use Mammatus\StructArmed\Rules\MustPairAttributeWithInterfaceRule;
use PHPUnit\Framework\TestCase;

/** What every Mammatus application shares, whatever its architecture. */
final readonly class MammatusPreset implements PresetInterface
{
    public function apply(Architecture $architecture): void
    {
        $architecture
            ->layer('Source', 'src/')
            ->layer('Tests', 'tests/')
            ->rule('source.must_match_psr4', new Psr4NamespaceRule('Source'))
            ->rule('tests.must_match_psr4', new Psr4NamespaceRule('Tests'))
            ->rule('source.must_pair_cron_with_action', new MustPairAttributeWithInterfaceRule('Source', Cron::class, Action::class))
            ->rule('source.must_pair_consumer_with_worker', new MustPairAttributeWithInterfaceRule('Source', Consumer::class, Worker::class))
            ->rule('source.may_not_depend_on_entry_point', new MayNotDependOnEntryPointRule('Source'))
            ->rule('source.may_not_contain_proxies', new MayNotBeProxyRule('Source'))
            ->rule('source.must_name_crons_after_what_they_do', new MustBeNamedRule('Source', Action::class, '/(?<!Cron)$/', 'SyncBuilds'))
            ->rule('source.must_name_workers_after_who_does_the_work', new MustBeNamedRule('Source', Worker::class, '/(?<!Work|Consum|Handl)[eo]r$/', 'DirectoryResolver'))
            ->rule('source.may_not_call_getenv', new MayNotCallFunctionRule('Source', 'getenv'))
            ->rule('source.may_not_use_superglobals', new MayNotUseSuperglobalsRule('Source'))
            ->rule('source.may_not_exit', new MayNotUseLanguageConstructRule('Source', 'exit'))
            ->rule('source.may_not_call_assert', new MayNotCallFunctionRule('Source', 'assert'))
            ->rule('tests.may_not_call_assert', new MayNotCallFunctionRule('Tests', 'assert'))
            ->rule('tests.may_not_extend_phpunit', new MayNotExtendClassRule('Tests', TestCase::class));
    }
}
