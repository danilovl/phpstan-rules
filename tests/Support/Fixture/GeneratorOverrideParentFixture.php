<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

abstract class GeneratorOverrideParentFixture
{
    /**
     * @return iterable<int>
     */
    abstract public function configureFields(): iterable;
}
