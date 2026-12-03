<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use IteratorAggregate;
use Override;

/**
 * @implements IteratorAggregate<int, int>
 */
final class GeneratorOverrideFixture extends GeneratorOverrideParentFixture implements IteratorAggregate
{
    /**
     * @return iterable<int>
     */
    public function configureFields(): iterable
    {
        yield 1;
    }

    /**
     * @return iterable<int, int>
     */
    #[Override]
    public function getIterator(): iterable
    {
        yield 1;
    }

    /**
     * @return iterable<int>
     */
    public function own(): iterable // error
    {
        yield 1;
    }
}
