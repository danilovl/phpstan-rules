<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\TestMethodNameLengthRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<TestMethodNameLengthRule>
 */
final class TestMethodNameLengthRuleTest extends RuleTestCase
{
    private ?TestMethodNameLengthRule $rule = null;

    public function testReportsViolations(): void
    {
        $files = [
            __DIR__ . '/../../Support/Fixture/TestMethodNameFixture.php',
            __DIR__ . '/../../Support/Fixture/NotATestCaseFixture.php'
        ];
        $expectedErrors = [
            ['Test method name "testThisNameIsDefinitelyLongerThanFortyCharacters" is longer than 40 characters: describe the behaviour in 3-5 words.', 13],
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testMaxLengthConfigured(): void
    {
        $this->rule = new TestMethodNameLengthRule(maxLength: 60);

        $this->analyse([__DIR__ . '/../../Support/Fixture/TestMethodNameFixture.php'], []);
    }

    protected function getRule(): Rule
    {
        return $this->rule ?? new TestMethodNameLengthRule;
    }
}
