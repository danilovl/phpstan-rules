<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\MultilineParametersRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<MultilineParametersRule>
 */
final class MultilineParametersRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Write the parameters of a function with three or more parameters or a long signature one per line.';

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/MultilineParametersFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 9],
            [self::MESSAGE, 17],
            [self::MESSAGE, 22],
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new MultilineParametersRule;
    }
}
