<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use RuntimeException;

final class ReadonlyChildFixture extends RuntimeException
{
    public function __construct(public readonly string $field)
    {
        parent::__construct($field);
    }
}
