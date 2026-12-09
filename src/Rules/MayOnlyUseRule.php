<?php

declare(strict_types=1);

namespace Mammatus\StructArmed\Rules;

use Boundwize\StructArmed\Analyser\ClassNode;
use Boundwize\StructArmed\Rule\AbstractLayerAwareRule;
use Boundwize\StructArmed\Rule\RuleInterface;
use Boundwize\StructArmed\Rule\RuleViolation;
use ReflectionClass;

use function array_any;
use function array_filter;
use function array_find;
use function class_exists;
use function interface_exists;
use function preg_match;
use function sprintf;
use function str_contains;
use function str_starts_with;

/**
 * A layer may use nothing but itself, the layers and packages it is given, and what comes with PHP.
 *
 * The exception is what PHP has to reach files, databases, other programs and other machines: a layer has to be given
 * those functions and classes as well.
 *
 * Prefer this to `ruleset()`: that does not look at packages, and calling it again replaces what was there.
 *
 * ```php
 * ->layer('Domain', 'src/Domain/')
 * ->layer('Application', 'src/Application/')
 * ->layer('Infrastructure', 'src/Infrastructure/')
 * ->rule('domain', new MayOnlyUseRule('Domain'))
 * ->rule('application', new MayOnlyUseRule('Application', 'Domain', 'Psr\Log'))
 * ->rule('infrastructure', new MayOnlyUseRule('Infrastructure', 'Domain', 'Application', 'Psr\Log', 'copy', 'unlink'))
 * ```
 *
 * Not allowed, as the domain was not given the package:
 *
 * ```php
 * namespace App\Domain;
 *
 * use React\Http\Browser;
 *
 * final readonly class Build
 * {
 *     public function __construct(private Browser $browser)
 *     {
 *     }
 * }
 * ```
 *
 * Not allowed, as the application was not given the infrastructure:
 *
 * ```php
 * namespace App\Application;
 *
 * use App\Infrastructure\CDN;
 *
 * final readonly class BuildPreparer
 * {
 *     public function __construct(private CDN $cdn)
 *     {
 *     }
 * }
 * ```
 *
 * Not allowed, as the application was not given the function, which reaches files:
 *
 * ```php
 * namespace App\Application;
 *
 * use function unlink;
 *
 * final readonly class BuildPreparer
 * {
 *     public function prepare(string $file): void
 *     {
 *         unlink($file);
 *     }
 * }
 * ```
 *
 * Allowed, as `Hash` is of the domain itself, and `Uri` comes with PHP:
 *
 * ```php
 * namespace App\Domain;
 *
 * use Uri\Rfc3986\Uri;
 *
 * final readonly class Build
 * {
 *     public function __construct(private Hash $hash, private Uri $source)
 *     {
 *     }
 * }
 * ```
 *
 * Allowed, as the application was given both the domain and the package:
 *
 * ```php
 * namespace App\Application;
 *
 * use App\Domain\Build;
 * use Psr\Log\LoggerInterface;
 *
 * final readonly class BuildPreparer
 * {
 *     public function __construct(private Build $build, private LoggerInterface $logger)
 *     {
 *     }
 * }
 * ```
 */
final class MayOnlyUseRule extends AbstractLayerAwareRule implements RuleInterface
{
    /** Functions and classes that come with PHP to reach files, databases, other programs and other machines */
    private const string WAYS_OUT = '/^(
        copy | f(close|gets|ile\w*|open|put\w*|read|seek|write) | glob | is_(dir|file|link|readable|writable) | mkdir | opendir | readfile | rename | rmdir | scandir | tempnam | tmpfile | touch | unlink | \w+_file | \w*DirectoryIterator | FilesystemIterator | GlobIterator | Spl\w*File\w*
        | mysqli\w* | odbc_\w+ | PDO(\\\\\w+)? | pg_\w+ | Redis\w* | SQLite3
        | exec | passthru | pcntl_\w+ | popen | posix_\w+ | proc_\w+ | shell_exec | system
        | curl_\w+ | dns_\w+ | ftp_\w+ | gethost\w+ | mail | p?fsockopen | SoapClient | socket_\w+ | stream_\w+
    )$/ix';

    /** @var array<string> */
    private readonly array $given;

    /** Gives the layer other layers, packages, and PHP's functions and classes to reach the outside world */
    public function __construct(private readonly string $layer, string ...$given)
    {
        $this->given = $given;
    }

    public function appliesTo(ClassNode $classNode): bool
    {
        return $classNode->isInLayer($this->layer);
    }

    public function evaluate(ClassNode $classNode): RuleViolation|null
    {
        $functions  = array_filter($classNode->functionCalls, static fn (string $function): bool => ! str_contains($function, '\\'));
        $dependency = array_find([...$classNode->dependencies, ...$functions], fn (string $dependency): bool => ! $this->mayUse($dependency));
        if ($dependency === null) {
            return null;
        }

        return new RuleViolation(
            message: sprintf('%s [%s] in layer [%s] must not use [%s]', $classNode->getType(), $classNode->className, $this->layer, $dependency),
            file: $classNode->file,
            line: $classNode->line,
            className: $classNode->className,
            layer: $classNode->layer,
        );
    }

    private function mayUse(string $dependency): bool
    {
        $class = $this->getDependencyNode($dependency);
        if ($class instanceof ClassNode) {
            return array_any([$this->layer, ...$this->given], $class->isInLayer(...));
        }

        if (array_any($this->given, static fn (string $given): bool => $dependency === $given || str_starts_with($dependency, $given . '\\'))) {
            return true;
        }

        $comesWithPHP = ! str_contains($dependency, '\\') || ((class_exists($dependency, false) || interface_exists($dependency, false)) && new ReflectionClass($dependency)->isInternal());

        return $comesWithPHP && preg_match(self::WAYS_OUT, $dependency) !== 1;
    }
}
