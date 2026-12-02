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
    private const string MESSAGE = 'Add an empty line before if, unless its condition uses only the variable assigned on the line above.';

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/BlankLineBeforeIfFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 16],
            [self::MESSAGE, 26],
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new BlankLineBeforeIfRule;
    }
}
