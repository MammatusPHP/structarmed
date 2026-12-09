<?php

declare(strict_types=1);

namespace Mammatus\StructArmed\Rules;

use Boundwize\StructArmed\Analyser\ClassNode;
use Boundwize\StructArmed\Rule\AbstractLayerAwareRule;
use Boundwize\StructArmed\Rule\RuleInterface;
use Boundwize\StructArmed\Rule\RuleViolation;
use Mammatus\Cron\Attributes\Cron;
use Mammatus\Queue\Attributes\Consumer;

use function array_any;
use function sprintf;

/**
 * Nothing but Mammatus calls crons and workers: no other class may depend on one.
 *
 * Send a worker its message instead. To use part of what a cron or worker does elsewhere, move that part to a class of
 * its own.
 *
 * ```php
 * ->rule('source.may_not_depend_on_entry_point', new MayNotDependOnEntryPointRule('Source'))
 * ```
 *
 * Not allowed, as `FileDownloader` is a worker:
 *
 * ```php
 * #[Consumer('download', 'download', DownloadFile::class, 8)]
 * final readonly class FileDownloader implements Worker
 * {
 *     public function handle(DownloadFile $work): void
 *     {
 *     }
 * }
 *
 * final readonly class Directory
 * {
 *     public function __construct(private FileDownloader $downloader)
 *     {
 *     }
 *
 *     public function download(string $path): void
 *     {
 *         $this->downloader->handle(new DownloadFile($path));
 *     }
 * }
 * ```
 *
 * Allowed, as Mammatus gets the message to the worker:
 *
 * ```php
 * final readonly class Directory
 * {
 *     public function __construct(private Producer $producer)
 *     {
 *     }
 *
 *     public function download(string $path): void
 *     {
 *         $this->producer->send(new DownloadFile($path));
 *     }
 * }
 * ```
 */
final class MayNotDependOnEntryPointRule extends AbstractLayerAwareRule implements RuleInterface
{
    private const array ATTRIBUTES = [Consumer::class, Cron::class];

    public function __construct(private readonly string $layer)
    {
    }

    public function appliesTo(ClassNode $classNode): bool
    {
        return $classNode->isInLayer($this->layer);
    }

    public function evaluate(ClassNode $classNode): RuleViolation|null
    {
        foreach ($classNode->dependencies as $dependency) {
            $entryPoint = $this->getDependencyNode($dependency);
            if ($entryPoint instanceof ClassNode && $entryPoint !== $classNode && array_any(self::ATTRIBUTES, $entryPoint->usesClass(...))) {
                return new RuleViolation(
                    message: sprintf('%s [%s] must not depend on entry point [%s]: send it work, or move what both need to another class', $classNode->getType(), $classNode->className, $dependency),
                    file: $classNode->file,
                    line: $classNode->line,
                    className: $classNode->className,
                    layer: $classNode->layer,
                );
            }
        }

        return null;
    }
}
