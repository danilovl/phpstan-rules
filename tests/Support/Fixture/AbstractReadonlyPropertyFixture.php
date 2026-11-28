<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

abstract class AbstractReadonlyPropertyFixture
{
    public function __construct(protected readonly int $limit) {}
}
