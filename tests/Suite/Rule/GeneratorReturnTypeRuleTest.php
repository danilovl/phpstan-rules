<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\GeneratorReturnTypeRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<GeneratorReturnTypeRule>
 */
final class GeneratorReturnTypeRuleTest extends RuleTestCase
{
    private const string MESSAGE = 'A function with yield declares the return type Generator.';

    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/GeneratorReturnTypeFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 21],
            [self::MESSAGE, 29]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testOverriddenMethodSkipped(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/GeneratorOverrideFixture.php'];
        $expectedErrors = [
            [self::MESSAGE, 33]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testDataProviderSkipped(): void
    {
        $this->analyse([__DIR__ . '/../../Support/Fixture/DataProviderFixture.php'], []);
    }

    protected function getRule(): Rule
    {
        return new GeneratorReturnTypeRule;
    }
}
