<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\BlankLineBeforeIfRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<BlankLineBeforeIfRule>
 */
final class BlankLineBeforeIfRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Add an empty line before if, unless its condition uses the variable assigned on the line above.';

    private const string STRICT_MESSAGE = 'Add an empty line before if, unless its condition uses only the variable assigned on the line above.';

    private const string FIXTURE = __DIR__ . '/../../Support/Fixture/BlankLineBeforeIfFixture.php';

    private ?BlankLineBeforeIfRule $rule = null;

    public function testReportsViolations(): void
    {
        $expectedErrors = [
            [self::MESSAGE, 26]
        ];

        $this->analyse([self::FIXTURE], $expectedErrors);
    }

    public function testStrictMode(): void
    {
        $this->rule = new BlankLineBeforeIfRule(strict: true);
        $expectedErrors = [
            [self::STRICT_MESSAGE, 16],
            [self::STRICT_MESSAGE, 26]
        ];

        $this->analyse([self::FIXTURE], $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return $this->rule ?? new BlankLineBeforeIfRule;
    }
}
