<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final readonly class ReadonlyClassFixture
{
    public function __construct(private int $limit) {}

    public function limit(): int
    {
        return $this->limit;
    }
}
