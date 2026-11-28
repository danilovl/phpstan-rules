<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class SingleParameterOnSeveralLines
{
    public function __construct(// error
        public string $name
    ) {}
}
