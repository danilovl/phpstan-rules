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

    private ?NoCallWithArgumentsInConditionRule $rule = null;

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/CallInConditionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 17],
            [self::MESSAGE, 25],
            [self::MESSAGE, 29],
            [self::MESSAGE, 38],
            [self::MESSAGE, 40],
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testSimpleCallAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/SimpleCallInConditionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 23],
            [self::MESSAGE, 26],
            [self::MESSAGE, 29],
            [self::MESSAGE, 32]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testConditionalPartsAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ConditionalExpressionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 15]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testSimpleCallConfigured(): void
    {
        $this->rule = new NoCallWithArgumentsInConditionRule(allowSimpleCall: false);
        $expectedErrors = [
            [self::MESSAGE, 14],
            [self::MESSAGE, 17],
            [self::MESSAGE, 20],
            [self::MESSAGE, 23],
            [self::MESSAGE, 26],
            [self::MESSAGE, 29],
            [self::MESSAGE, 32]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/SimpleCallInConditionFixture.php'], $expectedErrors);
    }

    public static function getAdditionalConfigFiles(): array
    {
        // registers the node visitors (conditional expressions, arguments of attributes)
        return [__DIR__ . '/../../../extension.neon'];
    }

    protected function getRule(): Rule
    {
        return $this->rule ?? new NoCallWithArgumentsInConditionRule;
    }
}
