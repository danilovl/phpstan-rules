<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use stdClass;

final class MultilineArrayTestLimitFixture
{
    /**
     * @return list<mixed>
     */
    public function run(string $path): array
    {
        $expected = ['total' => 2, 'ok' => 1, 'warning' => 1, 'failed' => 0];
        $wide = ['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5]; // error
        $config = ['modules' => ['billing' => ['role' => 'ROLE_ADMIN']]];
        $deep = [[[[1]]]]; // error
        $provider = ['getArray', ['key', '.', ['a']], ['a']];
        $objects = [new stdClass, new stdClass];
        $command = [
            'go',
            '--file', $path
        ];

        return [$expected, $wide, $config, $deep, $provider, $objects, $command];
    }

    public static function provideCases(): iterable
    {
        yield 'ignore wins over allow' => [['role' => 'admin'], ['role' => 'admin'], ['role' => 'admin'], 'ignore']; // error with checkYield
        yield [new stdClass(1), new stdClass(2), new stdClass(3)]; // error with checkYield
        yield 'inner array is checked' => [['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5]]; // error
        $notYielded = [['role' => 'admin'], ['role' => 'admin'], ['role' => 'admin'], 'ignore']; // error

        yield $notYielded;
    }
}
