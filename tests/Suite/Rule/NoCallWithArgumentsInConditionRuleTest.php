<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\NoCallWithArgumentsInConditionRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoCallWithArgumentsInConditionRule>
 */
final class NoCallWithArgumentsInConditionRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Assign the result of a method call with arguments to a variable before using it in a control structure.';

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/CallInConditionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 17],
            [self::MESSAGE, 21],
            [self::MESSAGE, 25],
            [self::MESSAGE, 29],
            [self::MESSAGE, 38],
            [self::MESSAGE, 40],
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new NoCallWithArgumentsInConditionRule;
    }
}
