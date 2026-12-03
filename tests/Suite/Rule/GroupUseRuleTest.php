<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\GroupUseRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<GroupUseRule>
 */
final class GroupUseRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Write a group use one name per line, with "{" at the end of the first line and "};" on its own line.';

    private const string FIXTURE = __DIR__ . '/../../Support/Fixture/GroupUseFixture.php';

    private ?GroupUseRule $rule = null;

    public function testReportsViolations(): void
    {
        $expectedErrors = [
            [self::MESSAGE, 10],
            [self::MESSAGE, 11],
            [self::MESSAGE, 14],
            [self::MESSAGE, 17]
        ];

        $this->analyse([self::FIXTURE], $expectedErrors);
    }

    public function testSingleLineConfigured(): void
    {
        $this->rule = new GroupUseRule(allowSingleLine: true);
        $expectedErrors = [
            [self::MESSAGE, 11],
            [self::MESSAGE, 14],
            [self::MESSAGE, 17]
        ];

        $this->analyse([self::FIXTURE], $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return $this->rule ?? new GroupUseRule;
    }
}
