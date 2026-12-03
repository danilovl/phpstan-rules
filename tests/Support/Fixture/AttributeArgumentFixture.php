<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

#[AttributeArgumentMarker(
    schema: new NewArgumentPair('a', 'b'),
    items: ['a' => 1, 'b' => 2, 'c' => 3],
    label: 'prefix' . self::SUFFIX,
    parameters: [new NewArgumentPair('a', 'b'), new NewArgumentPair('c', 'd')]
)]
final class AttributeArgumentFixture
{
    private const string SUFFIX = 'x';

    #[AttributeArgumentMarker(items: [new NewArgumentPair('a', 'b'), new NewArgumentPair('c', 'd')], deep: [[1], [2]])]
    public function run(): string
    {
        return self::SUFFIX;
    }
}
