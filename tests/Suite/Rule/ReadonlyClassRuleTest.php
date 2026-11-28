<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\ReadonlyClassRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<ReadonlyClassRule>
 */
final class ReadonlyClassRuleTest extends RuleTestCase
{
    public function testReportsViolations(): void
    {
        $files = [
            __DIR__ . '/../../Support/Fixture/ReadonlyCandidateFixture.php',
            __DIR__ . '/../../Support/Fixture/ReadonlyClassFixture.php',
            __DIR__ . '/../../Support/Fixture/MutablePropertyFixture.php',
            __DIR__ . '/../../Support/Fixture/StaticPropertyFixture.php',
            __DIR__ . '/../../Support/Fixture/ReadonlyChildFixture.php',
            __DIR__ . '/../../Support/Fixture/TraitUserFixture.php',
            __DIR__ . '/../../Support/Fixture/AbstractReadonlyPropertyFixture.php',
            __DIR__ . '/../../Support/Fixture/src/Helper/StringHelperFixture.php'
        ];
        $expectedErrors = [
            ['Class "ReadonlyCandidateFixture" has only readonly properties: declare it as "readonly class".', 5]
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new ReadonlyClassRule;
    }
}
