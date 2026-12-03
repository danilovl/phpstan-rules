<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\MultilineParametersRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<MultilineParametersRule>
 */
final class MultilineParametersRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Write the parameters of a long or already split function signature one per line.';

    private const string FIXTURE = __DIR__ . '/../../Support/Fixture/MultilineParametersFixture.php';

    private ?MultilineParametersRule $rule = null;

    public function testReportsViolations(): void
    {
        $expectedErrors = [
            [self::MESSAGE, 20],
            [self::MESSAGE, 34]
        ];

        $this->analyse([self::FIXTURE], $expectedErrors);
    }

    public function testSingleParameterAndUseAccepted(): void
    {
        $this->analyse([__DIR__ . '/../../Support/Fixture/MultilineParametersSingleFixture.php'], []);
    }

    public function testLineLengthOff(): void
    {
        $this->rule = new MultilineParametersRule(lineLength: 0);
        $expectedErrors = [
            [self::MESSAGE, 34]
        ];

        $this->analyse([self::FIXTURE], $expectedErrors);
    }

    public function testParameterLimit(): void
    {
        $this->rule = new MultilineParametersRule(parameters: 3);
        $expectedErrors = [
            [self::MESSAGE, 12],
            [self::MESSAGE, 20],
            [self::MESSAGE, 32],
            [self::MESSAGE, 34]
        ];

        $this->analyse([self::FIXTURE], $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return $this->rule ?? new MultilineParametersRule;
    }
}
