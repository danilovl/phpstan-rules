<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class ArrayEndKeyFixture
{
    /**
     * @param list<string> $list
     * @param array<string, int> $map
     */
    public function run(array $list, array $map): void
    {
        $last = $list[array_key_last($list)]; // error: array_last
        $first = $map[array_key_first($map)]; // error: array_first
        $lastOfList = $list[count($list) - 1]; // error: array_last
        $lastOfMap = $map[count($map) - 1]; // error: not a list
        $other = $list[array_key_last($map)]; // error: another array
        $list[array_key_last($list)] = 'x'; // error: write
        $this->take([$last, $first, $lastOfList, $lastOfMap, $other, $list]);
    }

    private function take(mixed $value): void {}
}
