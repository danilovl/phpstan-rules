<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class MultilineArrayConstantFixture
{
    private const array ORIENTATION_ANGLES = [3 => 180, 6 => -90, 8 => 90]; // error with default limits

    private const array PAIR = ['a' => 1, 'b' => 2]; // error with constants.keyedItems: 2

    /**
     * @return list<mixed>
     */
    public function run(): array
    {
        $angles = [3 => 180, 6 => -90, 8 => 90]; // error: not a constant

        return [self::ORIENTATION_ANGLES, self::PAIR, $angles];
    }
}
