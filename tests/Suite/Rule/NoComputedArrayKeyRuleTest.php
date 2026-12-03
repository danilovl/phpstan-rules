<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\NoComputedArrayKeyRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoComputedArrayKeyRule>
 */
final class NoComputedArrayKeyRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Compute the array key in a variable: only a variable, constant or literal is allowed inside [...].';

    private const string LAST_MESSAGE = 'Read the last item with array_last($array) instead of $array[array_key_last($array)] or $list[count($list) - 1].';

    private const string FIRST_MESSAGE = 'Read the first item with array_first($array) instead of $array[array_key_first($array)].';

    private ?NoComputedArrayKeyRule $rule = null;

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ComputedArrayKeyFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 18],
            [self::MESSAGE, 19],
            [self::MESSAGE, 20],
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testSingleAccessKeyAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/PropertyArrayKeyFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 18],
            [self::MESSAGE, 19]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testArrayEndFunctionsSuggested(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ArrayEndKeyFixture.php'];
        $expectedErrors = [
            [self::LAST_MESSAGE, 13],
            [self::FIRST_MESSAGE, 14],
            [self::LAST_MESSAGE, 15],
            [self::MESSAGE, 16],
            [self::MESSAGE, 17],
            [self::MESSAGE, 18]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testConditionalPartsAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ConditionalExpressionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 30]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testSingleAccessConfigured(): void
    {
        $this->rule = new NoComputedArrayKeyRule(allowSingleAccess: false);
        $expectedErrors = [
            [self::MESSAGE, 14],
            [self::MESSAGE, 15],
            [self::MESSAGE, 16],
            [self::MESSAGE, 17],
            [self::MESSAGE, 18],
            [self::MESSAGE, 19]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/PropertyArrayKeyFixture.php'], $expectedErrors);
    }

    public function testArrayEndFunctionsConfigured(): void
    {
        $this->rule = new NoComputedArrayKeyRule(suggestArrayEndFunctions: false);
        $expectedErrors = [
            [self::MESSAGE, 13],
            [self::MESSAGE, 14],
            [self::MESSAGE, 15],
            [self::MESSAGE, 16],
            [self::MESSAGE, 17],
            [self::MESSAGE, 18]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/ArrayEndKeyFixture.php'], $expectedErrors);
    }

    public function testIndexOffsetAllowed(): void
    {
        $expectedErrors = [
            [self::MESSAGE, 14],
            [self::MESSAGE, 15]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/IndexOffsetKeyFixture.php'], $expectedErrors);
    }

    public function testIndexOffsetConfigured(): void
    {
        $this->rule = new NoComputedArrayKeyRule(allowIndexOffset: false);
        $expectedErrors = [
            [self::MESSAGE, 12],
            [self::MESSAGE, 13],
            [self::MESSAGE, 14],
            [self::MESSAGE, 15]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/IndexOffsetKeyFixture.php'], $expectedErrors);
    }

    public static function getAdditionalConfigFiles(): array
    {
        // registers the node visitors (conditional expressions, arguments of attributes)
        return [__DIR__ . '/../../../extension.neon'];
    }

    protected function getRule(): Rule
    {
        return $this->rule ?? new NoComputedArrayKeyRule;
    }
}
