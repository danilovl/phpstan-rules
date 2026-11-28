<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use LogicException;
use PHPUnit\Framework\TestCase;

final class ConditionalExpectExceptionFixture extends TestCase
{
    public function testFailure(): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Failed.');

        throw new LogicException('Failed.');
    }

    public function testBranches(bool $fails, int $mode): void
    {
        if ($fails) {
            $this->expectException(LogicException::class); // error
            $this->expectExceptionMessage('Failed.'); // error
        } elseif ($mode > 1) {
            $this->expectExceptionCode(2); // error
        }

        $fails ? $this->expectExceptionMessage('Ternary.') : $this->assertTrue(true); // error

        match ($mode) {
            1 => $this->expectExceptionObject(new LogicException), // error
            default => $this->assertTrue(true)
        };
    }
}
