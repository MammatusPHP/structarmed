<?php

declare(strict_types=1);

namespace Mammatus\Tests\StructArmed\Rules;

use Boundwize\StructArmed\Architecture;
use Mammatus\StructArmed\Rules\MayOnlyUseRule;
use Mammatus\Tests\StructArmed\Analyse;
use PhpParser\Node;
use PHPUnit\Framework\Attributes\Test;
use WyriHaximus\TestUtilities\TestCase;

final class MayOnlyUseRuleTest extends TestCase
{
    #[Test]
    public function layersMayOnlyUseWhatTheyAreGiven(): void
    {
        self::assertSame(
            [
                'application: Class [App\\Application\\CdnPreparer] in layer [Application] must not use [App\\Infrastructure\\CDN]',
                'application: Class [App\\Application\\FinderPreparer] in layer [Application] must not use [PhpParser\\NodeFinder]',
                'domain: Class [App\\Domain\\Cleaner] in layer [Domain] must not use [unlink]',
                'domain: Class [App\\Domain\\Database] in layer [Domain] must not use [PDO]',
                'domain: Class [App\\Domain\\RemoteBuild] in layer [Domain] must not use [PhpParser\\NodeFinder]',
                'infrastructure: Class [App\\Infrastructure\\Copier] in layer [Infrastructure] must not use [copy]',
            ],
            Analyse::fixture('MayOnlyUse', Architecture::define()
                ->layer('Domain', 'src/Domain/')
                ->layer('Application', 'src/Application/')
                ->layer('Infrastructure', 'src/Infrastructure/')
                ->rule('domain', new MayOnlyUseRule('Domain'))
                ->rule('application', new MayOnlyUseRule('Application', 'Domain', Node::class))
                ->rule('infrastructure', new MayOnlyUseRule('Infrastructure', 'Domain', 'Application', 'PhpParser', 'PDO', 'unlink'))),
        );
    }
}
