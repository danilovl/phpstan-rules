<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\NoNestedArrayFunctionRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoNestedArrayFunctionRule>
 */
final class NoNestedArrayFunctionRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Assign the result of an array_*() function to a variable before passing it to another function.';

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/NestedArrayFunctionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 16],
            [self::MESSAGE, 17],
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new NoNestedArrayFunctionRule;
    }
}
