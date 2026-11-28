<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class TypedConstantFixture
{
    public const int LIMIT = 15;

    private const array NAMES = ['a', 'b'];

    public const PREFIX = 'item'; // error

    private const FIRST = 1; // error

    public function names(): array
    {
        return [self::LIMIT, self::NAMES, self::PREFIX, self::FIRST];
    }
}
