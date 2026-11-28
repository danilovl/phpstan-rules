<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use Generator;
use PHPUnit\Framework\TestCase;

final class ValidOrderTestFixture extends TestCase
{
    protected function setUp(): void {}

    public function testFirst(): void {}

    public function testSecond(): void {}

    public static function provideSecondCases(): Generator
    {
        yield [];
    }

    private function helper(): void {}
}
