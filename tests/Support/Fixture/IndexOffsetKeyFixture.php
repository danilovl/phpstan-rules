<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class IndexOffsetKeyFixture
{
    /**
     * @param list<int> $items
     */
    public function run(array $items, int $index, int $step): int
    {
        $next = $items[$index + 1] ?? 0; // allowed by default
        $previous = $items[$index - 1] ?? 0; // allowed by default
        $far = $items[$index + $step] ?? 0; // error
        $double = $items[$index * 2] ?? 0; // error

        return $next + $previous + $far + $double;
    }
}
