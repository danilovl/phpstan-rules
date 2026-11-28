<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class MutablePropertyFixture
{
    private int $count = 0;

    public function __construct(private readonly int $limit) {}

    public function increment(): bool
    {
        $this->count++;

        return $this->count < $this->limit;
    }
}
