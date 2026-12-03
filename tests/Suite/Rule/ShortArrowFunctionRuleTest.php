<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\ShortArrowFunctionRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<ShortArrowFunctionRule>
 */
final class ShortArrowFunctionRuleTest extends RuleTestCase
{
    private const string MULTILINE = 'Arrow function spans several lines: use a closure or move the logic into a method.';

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ArrowFunctionFixture.php'];
        $expectedErrors = [
            [self::MULTILINE, 13]
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new ShortArrowFunctionRule;
    }
}
