<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\DataProviderReturnTypeRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<DataProviderReturnTypeRule>
 */
final class DataProviderReturnTypeRuleTest extends RuleTestCase
{
    public function testReportsViolations(): void
    {
        $files = [__DIR__ . '/../../Support/Fixture/DataProviderFixture.php'];
        $expectedErrors = [
            ['Data provider "provideIterableCases" must be a static method returning Generator.', 28],
            ['Data provider "provideArrayCases" must be a static method returning Generator.', 33],
            ['Data provider "provideNotStaticCases" must be a static method returning Generator.', 38]
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new DataProviderReturnTypeRule;
    }
}
