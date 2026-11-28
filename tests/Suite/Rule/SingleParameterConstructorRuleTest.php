<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\SingleParameterConstructorRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<SingleParameterConstructorRule>
 */
final class SingleParameterConstructorRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'Declare a constructor with a single parameter on one line.';

    public function testValidConstructorsAreAccepted(): void
    {
        $files = [
            __DIR__ . '/../../Support/Fixture/SingleParameterOnOneLine.php',
            __DIR__ . '/../../Support/Fixture/SeveralParameters.php'
        ];

        $this->analyse($files, []);
    }

    public function testReportsViolations(): void
    {
        $files = [
            __DIR__ . '/../../Support/Fixture/SingleParameterOnSeveralLines.php',
            __DIR__ . '/../../Support/Fixture/SingleParameterWithAttribute.php'
        ];
        $expectedErrors = [
            [self::MESSAGE, 7],
            [self::MESSAGE, 9]
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new SingleParameterConstructorRule;
    }
}
