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

    private ?NoNestedArrayFunctionRule $rule = null;

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/NestedArrayFunctionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 16],
            [self::MESSAGE, 17],
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testMultilineCallArguments(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/MultilineCallArgumentFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 32]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testConditionalPartsAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ConditionalExpressionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 21]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testOwnLineConfigured(): void
    {
        $this->rule = new NoNestedArrayFunctionRule(allowOnOwnLine: false);
        $expectedErrors = [
            [self::MESSAGE, 29],
            [self::MESSAGE, 30],
            [self::MESSAGE, 32]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/MultilineCallArgumentFixture.php'], $expectedErrors);
    }

    public static function getAdditionalConfigFiles(): array
    {
        // registers the node visitors (arguments of attributes)
        return [__DIR__ . '/../../../extension.neon'];
    }

    protected function getRule(): Rule
    {
        return $this->rule ?? new NoNestedArrayFunctionRule;
    }
}
