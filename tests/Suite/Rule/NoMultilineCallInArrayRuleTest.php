<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\NoMultilineCallInArrayRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoMultilineCallInArrayRule>
 */
final class NoMultilineCallInArrayRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Assign the result of a multi-line call to a variable before putting it into an array.';

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/MultilineCallInArrayFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 22],
            [self::MESSAGE, 30]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testAttributeArgumentsIgnored(): void
    {
        $this->analyse([__DIR__ . '/../../Support/Fixture/AttributeArgumentFixture.php'], []);
    }

    public static function getAdditionalConfigFiles(): array
    {
        // registers the node visitors (conditional expressions, arguments of attributes)
        return [__DIR__ . '/../../../extension.neon'];
    }

    protected function getRule(): Rule
    {
        return new NoMultilineCallInArrayRule;
    }
}
