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

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/NewArgumentFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 12],
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new NoMultiArgumentNewArgumentRule;
    }
}
