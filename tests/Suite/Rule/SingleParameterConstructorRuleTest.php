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

    private const string ATTRIBUTE_MESSAGE = 'Declare a constructor whose single parameter has an attribute on several lines: the attribute and the parameter each on its own line.';

    public function testValidConstructorsAreAccepted(): void
    {
        $files = [
            __DIR__ . '/../../Support/Fixture/SingleParameterOnOneLine.php',
            __DIR__ . '/../../Support/Fixture/SingleServiceParameterOnOneLine.php',
            __DIR__ . '/../../Support/Fixture/SeveralParameters.php',
            __DIR__ . '/../../Support/Fixture/SingleParameterWithAttribute.php'
        ];

        $this->analyse($files, []);
    }

    public function testReportsViolations(): void
    {
        $files = [
            __DIR__ . '/../../Support/Fixture/SingleParameterOnSeveralLines.php',
            __DIR__ . '/../../Support/Fixture/SingleParameterWithAttributeOnOneLine.php'
        ];
        $expectedErrors = [
            [self::MESSAGE, 7],
            [self::ATTRIBUTE_MESSAGE, 9]
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new SingleParameterConstructorRule;
    }
}
