<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture\src\Helper;

final class StringHelperFixture
{
    public function __construct(private string $prefix) {} // error

    public static function upper(string $value): string
    {
        return mb_strtoupper($value);
    }

    public function prefix(string $value): string // error
    {
        return $this->prefix . $value;
    }

    private static function trimmed(string $value): string
    {
        return mb_trim($value);
    }
}
