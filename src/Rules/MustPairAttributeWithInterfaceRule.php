<?php

declare(strict_types=1);

namespace Mammatus\StructArmed\Rules;

use Boundwize\StructArmed\Analyser\ClassNode;
use Boundwize\StructArmed\Rule\RuleInterface;
use Boundwize\StructArmed\Rule\RuleViolation;

use function array_any;
use function implode;
use function sprintf;

/**
 * A class must have both the attribute and the interface, or neither. Given several interfaces, one of them will do.
 *
 * Use this for what Mammatus needs both of: it ignores a class with one but not the other, without a word.
 *
 * ```php
 * ->rule('crons', new MustPairAttributeWithInterfaceRule('Source', Cron::class, Action::class))
 * ->rule('pods', new MustPairAttributeWithInterfaceRule('Source', SplitOut::class, Action::class, Worker::class))
 * ```
 *
 * Not allowed, as the first misses its interface, and the second its attribute:
 *
 * ```php
 * #[Cron('clean-up', 300, '13 * * * *')]
 * #[SplitOut]
 * final readonly class CleanUp
 * {
 *     public function perform(): void
 *     {
 *     }
 * }
 *
 * #[SplitOut]
 * final readonly class SendReminders implements Action
 * {
 *     public function perform(): void
 *     {
 *     }
 * }
 * ```
 *
 * Allowed, as it has both attributes and the interface that goes with them:
 *
 * ```php
 * #[Cron('clean-up', 300, '13 * * * *')]
 * #[SplitOut]
 * final readonly class CleanUp implements Action
 * {
 *     public function perform(): void
 *     {
 *     }
 * }
 * ```
 *
 * Allowed as well, as it has none of them:
 *
 * ```php
 * final readonly class Reminder
 * {
 *     public function __construct(public string $text)
 *     {
 *     }
 * }
 * ```
 */
final readonly class MustPairAttributeWithInterfaceRule implements RuleInterface
{
    /** @var array<string> */
    private array $interfaces;

    public function __construct(private string $layer, private string $attribute, string ...$interfaces)
    {
        $this->interfaces = $interfaces;
    }

    public function appliesTo(ClassNode $classNode): bool
    {
        return $classNode->isClass() && ! $classNode->isAbstract && $classNode->isInLayer($this->layer);
    }

    public function evaluate(ClassNode $classNode): RuleViolation|null
    {
        if ($classNode->usesClass($this->attribute) === array_any($this->interfaces, $classNode->implementsInterface(...))) {
            return null;
        }

        return new RuleViolation(
            message: sprintf('Class [%s] must carry #[%s] and implement [%s], or neither', $classNode->className, $this->attribute, implode('] or [', $this->interfaces)),
            file: $classNode->file,
            line: $classNode->line,
            className: $classNode->className,
            layer: $classNode->layer,
        );
    }
}
