<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\NoArrayShapeRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoArrayShapeRule>
 */
final class NoArrayShapeRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Do not describe structured data with array{...} in src: use an object.';

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/src/ArrayShapeFixture.php', __DIR__ . '/../../Support/Fixture/ArrayShapeOutsideSourceFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 10],
            [self::MESSAGE, 20],
            [self::MESSAGE, 23],
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testOverriddenMethodAccepted(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/src/ArrayShapeOverrideFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 15]
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new NoArrayShapeRule;
    }
}
