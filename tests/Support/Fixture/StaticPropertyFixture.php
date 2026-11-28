<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class StaticPropertyFixture
{
    private static int $instances = 0;

    public function __construct(private readonly int $limit)
    {
        self::$instances++;
    }

    public function limit(): int
    {
        return $this->limit + self::$instances;
    }
}
