<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\NoCallChainArgumentRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoCallChainArgumentRule>
 */
final class NoCallChainArgumentRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Assign the result of a call chain to a variable before passing it as an argument.';

    private ?NoCallChainArgumentRule $rule = null;

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/CallChainArgumentFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 16],
            [self::MESSAGE, 17],
            [self::MESSAGE, 18],
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testMultilineCallArguments(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/MultilineCallArgumentFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 19],
            [self::MESSAGE, 27]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testQueryExpressionAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/QueryExpressionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 15]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testConditionalPartsAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ConditionalExpressionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 28]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testShortChainAllowedInline(): void
    {
        $this->rule = new NoCallChainArgumentRule;
        $expectedErrors = [
            [self::MESSAGE, 14],
            [self::MESSAGE, 15]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/InlineCallChainFixture.php'], $expectedErrors);
    }

    public function testInlineLineLengthOff(): void
    {
        $this->rule = new NoCallChainArgumentRule(inlineLineLength: 0);
        $expectedErrors = [
            [self::MESSAGE, 14]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/InlineCallChainFixture.php'], $expectedErrors);
    }

    public function testOwnLineCallsConfigured(): void
    {
        $this->rule = new NoCallChainArgumentRule(ownLineCalls: 1, inlineCalls: 1);
        $expectedErrors = [
            [self::MESSAGE, 18],
            [self::MESSAGE, 19],
            [self::MESSAGE, 24],
            [self::MESSAGE, 25],
            [self::MESSAGE, 27]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/MultilineCallArgumentFixture.php'], $expectedErrors);
    }

    public function testQueryMethodsConfigured(): void
    {
        $this->rule = new NoCallChainArgumentRule(queryExpressionMethods: [], inlineCalls: 1);
        $expectedErrors = [
            [self::MESSAGE, 10],
            [self::MESSAGE, 14],
            [self::MESSAGE, 15]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/QueryExpressionFixture.php'], $expectedErrors);
    }

    public static function getAdditionalConfigFiles(): array
    {
        // registers the node visitors (arguments of attributes)
        return [__DIR__ . '/../../../extension.neon'];
    }

    protected function getRule(): Rule
    {
        // inlineCalls: 1 - every chain of two calls is reported, the fixtures check the chain detection
        return $this->rule ?? new NoCallChainArgumentRule(inlineCalls: 1);
    }
}
