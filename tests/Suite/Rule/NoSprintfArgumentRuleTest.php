<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\NoSprintfArgumentRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoSprintfArgumentRule>
 */
final class NoSprintfArgumentRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Assign the sprintf() result to a variable before passing it as an argument.';

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/SprintfArgumentFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 13],
            [self::MESSAGE, 16],
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testConditionalPartsAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/ConditionalExpressionFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 23]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public static function getAdditionalConfigFiles(): array
    {
        // registers the node visitors (conditional expressions, arguments of attributes)
        return [__DIR__ . '/../../../extension.neon'];
    }

    protected function getRule(): Rule
    {
        return new NoSprintfArgumentRule;
    }
}
