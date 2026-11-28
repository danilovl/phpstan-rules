<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DataProviderFixture extends TestCase
{
    #[DataProvider('provideGeneratorCases')]
    public function testGenerator(int $value): void {}

    #[DataProvider('provideIterableCases')]
    public function testIterable(int $value): void {}

    #[DataProvider('provideArrayCases')]
    public function testArray(int $value): void {}

    #[DataProvider('provideNotStaticCases')]
    public function testNotStatic(int $value): void {}

    public static function provideGeneratorCases(): Generator
    {
        yield 'one' => [1];
    }

    public static function provideIterableCases(): iterable // error
    {
        yield 'one' => [1];
    }

    public static function provideArrayCases(): array // error
    {
        return ['one' => [1]];
    }

    public function provideNotStaticCases(): Generator // error
    {
        yield 'one' => [1];
    }

    public static function notAProvider(): array
    {
        return [];
    }
}
