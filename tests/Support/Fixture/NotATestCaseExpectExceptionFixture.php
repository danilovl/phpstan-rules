<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class NotATestCaseExpectExceptionFixture
{
    public function run(bool $fails): void
    {
        if ($fails) {
            $this->expectException();
        }
    }

    private function expectException(): void {}
}
