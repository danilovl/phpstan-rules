<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\UseGroupingRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<UseGroupingRule>
 */
final class UseGroupingRuleTest extends RuleTestCase
{
    public function testReportsViolations(): void
    {
        $expectedErrors = [
            ['Group the names imported from PhpParser\Node in one use.', 10],
            ['Group the names imported from PhpParser\Node\Scalar in one use.', 15]
        ];

        $this->analyse([__DIR__ . '/../../Support/Fixture/UseGroupingFixture.php'], $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new UseGroupingRule;
    }
}
