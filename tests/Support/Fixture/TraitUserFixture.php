<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class TraitUserFixture
{
    use MutableTraitPropertyFixture;

    public function __construct(private readonly int $limit) {}

    public function next(): int
    {
        $this->counter++;

        return $this->counter + $this->limit;
    }
}
