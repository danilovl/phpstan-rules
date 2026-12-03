<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use Attribute;

#[Attribute(Attribute::TARGET_ALL)]
final class AttributeArgumentMarker
{
    public function __construct(mixed ...$arguments) {}
}
