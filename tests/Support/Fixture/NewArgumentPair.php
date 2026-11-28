<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class NewArgumentPair
{
    public function __construct(
        public string $first,
        public string $second = ''
    ) {}
}
