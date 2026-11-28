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

    protected function getRule(): Rule
    {
        return new NoComputedArrayKeyRule;
    }
}
