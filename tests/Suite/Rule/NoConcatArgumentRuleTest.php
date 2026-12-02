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

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ConcatArgumentFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 13],
            [self::MESSAGE, 16],
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new NoConcatArgumentRule;
    }
}
