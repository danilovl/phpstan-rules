<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\MultilineArrayRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<MultilineArrayRule>
 */
final class MultilineArrayRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Write an array with a nested array, with objects or with three or more keyed items on several lines, one item per line.';

    private const string SHARED_LINE_MESSAGE = 'Write each item of a multi-line array on its own line.';

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/MultilineArrayFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 16],
            [self::MESSAGE, 17],
            [self::MESSAGE, 18],
            [self::MESSAGE, 19],
            [self::SHARED_LINE_MESSAGE, 23],
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new MultilineArrayRule;
    }
}
