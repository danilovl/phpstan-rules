<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\ConditionalExpectExceptionRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<ConditionalExpectExceptionRule>
 */
final class ConditionalExpectExceptionRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Do not call "%s()" conditionally: split the success and failure cases into separate tests.';

    public function testReportsViolations(): void
    {
        $files = [
            __DIR__ . '/../../Support/Fixture/ConditionalExpectExceptionFixture.php',
            __DIR__ . '/../../Support/Fixture/NotATestCaseExpectExceptionFixture.php'
        ];
        $expectedErrors = [
            [$this->message('expectException'), 21],
            [$this->message('expectExceptionMessage'), 22],
            [$this->message('expectExceptionCode'), 24],
            [$this->message('expectExceptionMessage'), 27],
            [$this->message('expectExceptionObject'), 30]
        ];

        $this->analyse($files, $expectedErrors);
    }

    private function message(string $method): string
    {
        return sprintf(self::MESSAGE, $method);
    }

    protected function getRule(): Rule
    {
        return new ConditionalExpectExceptionRule;
    }
}
