<?php

declare(strict_types=1);

namespace Mammatus\Tests\StructArmed;

use Attribute;

/** Stands in for an attribute that goes with either of several interfaces, like mammatus/kubernetes-attributes' SplitOut */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class SplitOut
{
}
