<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\NoMultiArgumentNewArgumentRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoMultiArgumentNewArgumentRule>
 */
final class NoMultiArgumentNewArgumentRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Assign an object created with several arguments to a variable before passing it as an argument.';

    private ?NoMultiArgumentNewArgumentRule $rule = null;

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/NewArgumentFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 12],
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testMultilineCallArguments(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/MultilineCallArgumentFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 17],
            [self::MESSAGE, 21],
            [self::MESSAGE, 23]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testAttributeArgumentsIgnored(): void
    {
        $this->analyse([__DIR__ . '/../../Support/Fixture/AttributeArgumentFixture.php'], []);
    }

    public function testConditionalPartsAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ConditionalExpressionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 32]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testNamedOnOwnLineConfigured(): void
    {
        $this->rule = new NoMultiArgumentNewArgumentRule(allowNamedOnOwnLine: false);
        $expectedErrors = [
            [self::MESSAGE, 16],
            [self::MESSAGE, 17],
            [self::MESSAGE, 21],
            [self::MESSAGE, 23]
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
        return $this->rule ?? new NoMultiArgumentNewArgumentRule;
    }
}
