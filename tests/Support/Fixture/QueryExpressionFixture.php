<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class QueryExpressionFixture
{
    public function run(self $queryBuilder): void
    {
        $queryBuilder
            ->andWhere($queryBuilder->expr()->andX(
                $queryBuilder->expr()->gte('event.start', ':start'),
                $queryBuilder->expr()->lte('event.end', ':end')
            ))
            ->andWhere($queryBuilder->expr()->in('event.id', ':ids'));
        $queryBuilder->andWhere($queryBuilder->self()->name()); // error
    }

    public function expr(): self
    {
        return $this;
    }

    public function andX(string ...$parts): string
    {
        return implode(' AND ', $parts);
    }

    public function gte(string $field, string $value): string
    {
        return $field . ' >= ' . $value;
    }

    public function lte(string $field, string $value): string
    {
        return $field . ' <= ' . $value;
    }

    public function in(string $field, string $value): string
    {
        return $field . ' IN ' . $value;
    }

    public function andWhere(string $condition): self
    {
        return $condition === '' ? $this : $this;
    }

    public function self(): self
    {
        return $this;
    }

    public function name(): string
    {
        return '';
    }
}
