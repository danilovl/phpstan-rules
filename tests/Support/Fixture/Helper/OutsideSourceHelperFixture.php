<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture\Helper;

final class OutsideSourceHelperFixture
{
    public function __construct(private string $prefix) {}

    public function prefix(string $value): string
    {
        return $this->prefix . $value;
    }
}
