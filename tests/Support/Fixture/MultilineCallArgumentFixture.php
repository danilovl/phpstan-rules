<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use DateTimeImmutable;

final class MultilineCallArgumentFixture
{
    /**
     * @param list<array<string, int>> $first
     * @param list<array<string, int>> $second
     */
    public function run(DateTimeImmutable $start, DateTimeImmutable $end, array $first, array $second, string $name): void
    {
        $this->take(
            first: new NewArgumentPair($name, 'b'),
            second: new NewArgumentPair($start->format('Y'), 'b'), // error newArgument
            third: $start->diff($end)->format('%y'),
            fourth: $this->self()->self()->self()->name() // error callChainArgument
        );
        $this->take(new NewArgumentPair($name, 'b')); // error newArgument
        $this->take(
            new NewArgumentPair($name, 'b'), // error newArgument
            $start->diff($end)->format('%m'),
            $this->self()->self()->name()
        );
        $this->take($start->diff($end)->format('%d')); // error callChainArgument
        $merged = array_merge(
            array_column($first, 'id'),
            array_column($second, 'id')
        );
        $inline = array_merge(array_column($first, 'id'), $merged); // error nestedArrayFunction
        $this->take($inline);
    }

    public function self(): self
    {
        return $this;
    }

    public function name(): string
    {
        return '';
    }

    private function take(mixed $first = null, mixed $second = null, mixed $third = null, mixed $fourth = null): void {}
}
