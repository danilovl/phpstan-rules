<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class MultilineArrayTupleFixture
{
    private const int LIMIT = 10;

    /**
     * @return list<mixed>
     */
    public function run(int $value): array
    {
        $days = [['2025-03-01', 2_500], ['2025-03-02', 1_500], ['2025-03-03', 2_000]];
        $limits = [[self::LIMIT, -1], [PHP_INT_MAX, 0], [1, 1]];
        $named = [['day' => '2025-03-01'], ['day' => '2025-03-02'], ['day' => '2025-03-03']]; // error
        $mixed = [['2025-03-01', $value], ['2025-03-02', $value], ['2025-03-03', $value]]; // error
        $long = [['2025-03-01 00:00:00 long text', 2_500], ['2025-03-02 00:00:00 long text', 1_500], ['2025-03-03', 2_000]]; // error

        return [$days, $limits, $named, $mixed, $long];
    }
}
