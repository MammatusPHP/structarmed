<?php

declare(strict_types=1);

namespace Mammatus\Tests\StructArmed\Rules;

use Boundwize\StructArmed\Architecture;
use Mammatus\Cron\Attributes\Cron;
use Mammatus\Cron\Contracts\Action;
use Mammatus\Queue\Contracts\Worker;
use Mammatus\StructArmed\Rules\MustPairAttributeWithInterfaceRule;
use Mammatus\Tests\StructArmed\Analyse;
use Mammatus\Tests\StructArmed\SplitOut;
use PHPUnit\Framework\Attributes\Test;
use WyriHaximus\TestUtilities\TestCase;

final class MustPairAttributeWithInterfaceRuleTest extends TestCase
{
    #[Test]
    public function classesMustHaveBothOrNeither(): void
    {
        self::assertSame(
            [
                'crons: Class [App\\MissingAttribute] must carry #[Mammatus\\Cron\\Attributes\\Cron] and implement [Mammatus\\Cron\\Contracts\\Action], or neither',
                'crons: Class [App\\MissingInterface] must carry #[Mammatus\\Cron\\Attributes\\Cron] and implement [Mammatus\\Cron\\Contracts\\Action], or neither',
                'pods: Class [App\\LoneSplitOut] must carry #[Mammatus\\Tests\\StructArmed\\SplitOut] and implement [Mammatus\\Cron\\Contracts\\Action] or [Mammatus\\Queue\\Contracts\\Worker], or neither',
                'pods: Class [App\\MissingAttribute] must carry #[Mammatus\\Tests\\StructArmed\\SplitOut] and implement [Mammatus\\Cron\\Contracts\\Action] or [Mammatus\\Queue\\Contracts\\Worker], or neither',
            ],
            Analyse::fixture('MustPairAttributeWithInterface', Architecture::define()
                ->layer('Source', 'src/')
                ->rule('crons', new MustPairAttributeWithInterfaceRule('Source', Cron::class, Action::class))
                ->rule('pods', new MustPairAttributeWithInterfaceRule('Source', SplitOut::class, Action::class, Worker::class))),
        );
    }
}
