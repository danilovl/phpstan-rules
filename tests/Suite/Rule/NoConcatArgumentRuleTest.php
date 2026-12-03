<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\NoConcatArgumentRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoConcatArgumentRule>
 */
final class NoConcatArgumentRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Assign the concatenated string to a variable before passing it as an argument.';

    private ?NoConcatArgumentRule $rule = null;

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ConcatArgumentFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 13],
            [self::MESSAGE, 16],
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testSqlFragmentsAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/SqlConcatFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 11]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testConditionalPartsAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ConditionalExpressionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 19],
            [self::MESSAGE, 34],
            [self::MESSAGE, 40]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testSqlAllowanceConfigured(): void
    {
        $this->rule = new NoConcatArgumentRule(allowSql: false);
        $expectedErrors = [
            [self::MESSAGE, 9],
            [self::MESSAGE, 10],
            [self::MESSAGE, 11]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/SqlConcatFixture.php'], $expectedErrors);
    }

    public static function getAdditionalConfigFiles(): array
    {
        // registers the node visitors (arguments of attributes)
        return [__DIR__ . '/../../../extension.neon'];
    }

    protected function getRule(): Rule
    {
        return $this->rule ?? new NoConcatArgumentRule;
    }
}
