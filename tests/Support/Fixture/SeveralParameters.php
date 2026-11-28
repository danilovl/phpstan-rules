<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class SeveralParameters
{
    public function __construct(
        public string $name,
        public string $title
    ) {}
}
