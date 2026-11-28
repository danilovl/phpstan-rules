<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class ReadonlyCandidateFixture // error
{
    private readonly string $prefix;

    public function __construct(private readonly int $limit)
    {
        $this->prefix = 'item';
    }

    public function label(): string
    {
        return $this->prefix . $this->limit;
    }
}
