<?php

declare(strict_types=1);

namespace Mammatus\StructArmed\Rules;

use Boundwize\StructArmed\Analyser\ClassNode;
use Boundwize\StructArmed\Rule\AbstractLayerAwareRule;
use Boundwize\StructArmed\Rule\RuleInterface;
use Boundwize\StructArmed\Rule\RuleViolation;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Param;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Return_;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\NameResolver;
use PhpParser\ParserFactory;

use function array_any;
use function array_filter;
use function array_find;
use function array_map;
use function array_unique;
use function count;
use function implode;
use function in_array;
use function php_strip_whitespace;
use function sprintf;

/**
 * A class may not exist to do no more than pass calls on: the class it passes them on to can take its place.
 *
 * That goes for a class of which every public method is a single call to the same class of the project, one its
 * constructor takes. It does not go for an adapter, which implements an interface of the project.
 *
 * ```php
 * ->rule('source.may_not_contain_proxies', new MayNotBeProxyRule('Source'))
 * ```
 *
 * Not allowed, as `SyncBuilds` can be the cron itself:
 *
 * ```php
 * #[Cron('sync-builds', 300, '13 * * * *')]
 * final readonly class SyncBuildsCron implements Action
 * {
 *     public function __construct(private SyncBuilds $syncBuilds)
 *     {
 *     }
 *
 *     public function perform(): void
 *     {
 *         $this->syncBuilds->sync();
 *     }
 * }
 * ```
 *
 * Allowed, as it does the work:
 *
 * ```php
 * #[Cron('sync-builds', 300, '13 * * * *')]
 * final readonly class SyncBuilds implements Action
 * {
 *     public function __construct(private LatestBuilds $builds, private Producer $producer)
 *     {
 *     }
 *
 *     public function perform(): void
 *     {
 *         foreach ($this->builds->all() as $build) {
 *             $this->producer->send(new PrepareBuild($build));
 *         }
 *     }
 * }
 * ```
 *
 * Allowed, as it is an adapter, and `Filesystem` knows nothing of releases:
 *
 * ```php
 * final readonly class VersionFolders implements Mirror
 * {
 *     public function __construct(private Filesystem $filesystem)
 *     {
 *     }
 *
 *     public function place(Release $release, string $path, string $file): void
 *     {
 *         $this->filesystem->copy($file, '/output/' . $release->version . '/' . $path);
 *     }
 * }
 * ```
 *
 * Allowed as well, as what it calls comes from a package, which cannot listen to `Shutdown` itself:
 *
 * ```php
 * use Interop\Queue\Context;
 *
 * final readonly class CloseQueue implements Listener
 * {
 *     public function __construct(private Context $context)
 *     {
 *     }
 *
 *     public function shutdown(Shutdown $event): void
 *     {
 *         $this->context->close();
 *     }
 * }
 * ```
 */
final class MayNotBeProxyRule extends AbstractLayerAwareRule implements RuleInterface
{
    public function __construct(private readonly string $layer)
    {
    }

    public function appliesTo(ClassNode $classNode): bool
    {
        return $classNode->isClass() && $classNode->isInLayer($this->layer);
    }

    public function evaluate(ClassNode $classNode): RuleViolation|null
    {
        $statements = new NodeTraverser(new NameResolver())->traverse(new ParserFactory()->createForNewestSupportedVersion()->parse(php_strip_whitespace($classNode->file)) ?? []);
        $class      = new NodeFinder()->findFirst($statements, static fn (Node $node): bool => $node instanceof Class_ && $node->namespacedName?->toString() === $classNode->className);
        if (! $class instanceof Class_ || array_any($classNode->implements, fn (string $interface): bool => $this->getDependencyNode($interface) instanceof ClassNode)) {
            return null;
        }

        $methods = array_filter($class->getMethods(), static fn (ClassMethod $method): bool => $method->isPublic() && ! $method->isStatic() && ! $method->isMagic());
        $targets = array_unique(array_map(fn (ClassMethod $method): string => $this->target($method, $class), $methods));
        if (count($targets) !== 1 || in_array('', $targets, true)) {
            return null;
        }

        return new RuleViolation(
            message: sprintf('Class [%s] must do more than pass its calls on to [%s], which can take its place', $classNode->className, implode('', $targets)),
            file: $classNode->file,
            line: $classNode->line,
            className: $classNode->className,
            layer: $classNode->layer,
        );
    }

    /** @return string The class of the project this method passes its call on to, empty when it does anything else */
    private function target(ClassMethod $method, Class_ $class): string
    {
        $statement = $method->stmts[0] ?? null;
        $call      = $statement instanceof Expression || $statement instanceof Return_ ? $statement->expr : null;
        if (count($method->stmts ?? []) !== 1 || ! $call instanceof MethodCall || ! $call->var instanceof PropertyFetch || ! $call->var->name instanceof Identifier) {
            return '';
        }

        $property  = $call->var->name->toString();
        $parameter = array_find($class->getMethod('__construct')->params ?? [], static fn (Param $parameter): bool => $parameter->var instanceof Variable && $parameter->var->name === $property);

        return $parameter?->type instanceof Name && $this->getDependencyNode($parameter->type->toString())?->isClass() === true ? $parameter->type->toString() : '';
    }
}
