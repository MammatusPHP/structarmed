<?php

declare(strict_types=1);

namespace Mammatus\StructArmed;

use Boundwize\StructArmed;
use Boundwize\StructArmed\Rule\Rules\Class_\MayNotImplementInterfaceRule;
use Mammatus\Cron\Contracts\Action;
use Mammatus\Queue\Contracts\Work;
use Mammatus\Queue\Contracts\Worker;
use Mammatus\StructArmed\Rules\MayOnlyUseRule;

use function array_map;

/**
 * The architectures a Mammatus application can choose from. What is specific to the application goes on top:
 *
 * ```php
 * return Architecture::hexagonalWithDDD()
 *     ->layer('Protocol', 'src/Infrastructure/Protocol/')
 *     ->rule('protocol.may_only_use_the_domain', new MayOnlyUseRule('Protocol', 'Domain'));
 * ```
 *
 * | | `hexagonal()` | `hexagonalWithDDD()` | `DDD()` |
 * | --- | --- | --- | --- |
 * | The application reaches the outside world through ports | Yes | Yes | No |
 * | The domain stands on its own | No | Yes | Yes |
 *
 * @api
 */
final class Architecture
{
    /**
     * [Hexagonal architecture](https://alistair.cockburn.us/hexagonal-architecture): the application reaches the outside
     * world through ports, interfaces of its own, which adapters in the infrastructure implement. The crons, the workers
     * and their messages are part of the application, as Mammatus is the adapter that calls it.
     *
     * ```
     * src/
     *   Application/       may use packages for annotations, logging and sending messages
     *   Infrastructure/    may use everything
     *   …                  may use nothing
     * ```
     */
    public static function hexagonal(): StructArmed\Architecture
    {
        return self::addHexagon(self::define(), []);
    }

    /**
     * Hexagonal architecture around a domain that stands on its own, as in
     * [Explicit Architecture](https://herbertograca.com/2017/11/16/explicit-architecture-01-ddd-hexagonal-onion-clean-cqrs-how-i-put-it-all-together/).
     *
     * ```
     * src/
     *   Domain/            may use nothing
     *   Application/       may use the domain, and packages for annotations, logging and sending messages
     *   Infrastructure/    may use everything
     *   …                  may use nothing
     * ```
     */
    public static function hexagonalWithDDD(): StructArmed\Architecture
    {
        return self::addHexagon(self::DDD(), ['Domain']);
    }

    /**
     * Domain-driven design: the domain stands on its own, whatever the rest of the application looks like.
     *
     * ```
     * src/
     *   Domain/            may use nothing
     *   …                  may use everything
     * ```
     */
    public static function DDD(): StructArmed\Architecture
    {
        return self::define()
            ->layer('Domain', 'src/Domain/')
            ->rule('domain.may_only_use_itself', new MayOnlyUseRule('Domain'));
    }

    private static function define(): StructArmed\Architecture
    {
        return StructArmed\Architecture::define()->withPreset(new MammatusPreset());
    }

    /** @param list<string> $core The layers the application is built on */
    private static function addHexagon(StructArmed\Architecture $architecture, array $core): StructArmed\Architecture
    {
        return $architecture
            ->layer('Application', 'src/Application/')
            ->layer('Infrastructure', 'src/Infrastructure/')
            ->layer('Elsewhere', 'src/', array_map(static fn (string $layer): string => 'src/' . $layer . '/', [...$core, 'Application', 'Infrastructure']))
            ->rule('source.must_be_in_a_layer', new MayOnlyUseRule('Elsewhere'))
            ->rule('application.may_only_reach_out_through_ports', new MayOnlyUseRule(
                'Application',
                'DI\Attribute',
                'EventSauce\ObjectHydrator',
                'Mammatus\Cron\Attributes',
                'Mammatus\Cron\Contracts',
                'Mammatus\Kubernetes',
                'Mammatus\Queue\Attributes',
                'Mammatus\Queue\Contracts',
                'OpenTelemetry\API\Instrumentation',
                'Psr\Log',
                'WyriHaximus\PSR3',
                ...$core,
            ))
            ->rule('infrastructure.may_not_contain_crons', new MayNotImplementInterfaceRule('Infrastructure', Action::class))
            ->rule('infrastructure.may_not_contain_workers', new MayNotImplementInterfaceRule('Infrastructure', Worker::class))
            ->rule('infrastructure.may_not_contain_messages', new MayNotImplementInterfaceRule('Infrastructure', Work::class));
    }
}
