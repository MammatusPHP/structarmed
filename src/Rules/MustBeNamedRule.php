<?php

declare(strict_types=1);

namespace Mammatus\StructArmed\Rules;

use Boundwize\StructArmed\Analyser\ClassNode;
use Boundwize\StructArmed\Rule\RuleInterface;
use Boundwize\StructArmed\Rule\RuleViolation;

use function sprintf;

/**
 * A class that implements an interface must have a name that matches a pattern.
 *
 * Use this to have names tell what a class does: what kind of class it is, its interface already tells. The last
 * argument is an example of a good name, for whoever gets to see the violation.
 *
 * ```php
 * ->rule('workers', new MustBeNamedRule('Source', Worker::class, '/(?<!Work|Consum|Handl)[eo]r$/', 'DirectoryResolver'))
 * ->rule('crons', new MustBeNamedRule('Source', Action::class, '/(?<!Cron)$/', 'SyncBuilds'))
 * ```
 *
 * Not allowed, as the first and the last repeat what they implement, and the second does not tell who does the work:
 *
 * ```php
 * final readonly class ResolveDirectoryWorker implements Worker
 * final readonly class ResolveDirectory implements Worker
 * final readonly class SyncBuildsCron implements Action
 * ```
 *
 * Allowed:
 *
 * ```php
 * final readonly class DirectoryResolver implements Worker
 * final readonly class ThumbnailGenerator implements Worker
 * final readonly class SyncBuilds implements Action
 * ```
 *
 * Allowed as well, as it implements neither:
 *
 * ```php
 * final readonly class ResolveDirectory implements Work
 * ```
 */
final readonly class MustBeNamedRule implements RuleInterface
{
    public function __construct(private string $layer, private string $interface, private string $pattern, private string $example)
    {
    }

    public function appliesTo(ClassNode $classNode): bool
    {
        return $classNode->isClass() && $classNode->isInLayer($this->layer) && $classNode->implementsInterface($this->interface);
    }

    public function evaluate(ClassNode $classNode): RuleViolation|null
    {
        if ($classNode->nameMatches($this->pattern)) {
            return null;
        }

        return new RuleViolation(
            message: sprintf('Class [%s] implementing [%s] must have a name like [%s], matching %s', $classNode->className, $this->interface, $this->example, $this->pattern),
            file: $classNode->file,
            line: $classNode->line,
            className: $classNode->className,
            layer: $classNode->layer,
        );
    }
}
