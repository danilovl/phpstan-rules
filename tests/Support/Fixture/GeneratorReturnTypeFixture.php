<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use Generator;
use Traversable;

final class GeneratorReturnTypeFixture
{
    /**
     * @return Generator<int>
     */
    public function generator(): Generator
    {
        yield 1;
    }

    /**
     * @return iterable<int>
     */
    public function iterable(): iterable // error
    {
        yield 1;
    }

    /**
     * @return Traversable<int>
     */
    public function delegated(): Traversable // error
    {
        yield from [1];
    }

    /**
     * @return list<callable>
     */
    public function nested(): array
    {
        $callback = static function (): Generator {
            yield 1;
        };

        return [$callback];
    }

    /**
     * @return list<int>
     */
    public function plain(): array
    {
        return [1];
    }
}
