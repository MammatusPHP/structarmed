<?php

declare(strict_types=1);

namespace Mammatus\Tests\StructArmed;

use Boundwize\StructArmed\Analyser\Analyser;
use Boundwize\StructArmed\Architecture;
use Boundwize\StructArmed\Rule\RuleViolation;

use function array_map;
use function iterator_to_array;
use function sort;

final class Analyse
{
    /** @return list<string> Every violation in the fixture as `rule: message`, sorted */
    public static function fixture(string $fixture, Architecture $architecture): array
    {
        $violations = array_map(
            static fn (RuleViolation $violation): string => $violation->ruleKey . ': ' . $violation->message,
            iterator_to_array(new Analyser(__DIR__ . '/Fixtures/' . $fixture)->analyse($architecture), false),
        );
        sort($violations);

        return $violations;
    }
}
