<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\TypedConstantRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<TypedConstantRule>
 */
final class TypedConstantRuleTest extends RuleTestCase
{
    public function testReportsViolations(): void
    {
        $files = [
            __DIR__ . '/../../Support/Fixture/TypedConstantFixture.php',
            __DIR__ . '/../../Support/Fixture/UntypedInterfaceConstantFixture.php'
        ];
        $expectedErrors = [
            ['Constant "PREFIX" must declare its type: private const int LIMIT = 15;', 11],
            ['Constant "FIRST" must declare its type: private const int LIMIT = 15;', 13],
            ['Constant "UNTYPED" must declare its type: private const int LIMIT = 15;', 9]
        ];

        $this->analyse($files, $expectedErrors);
    }

    protected function getRule(): Rule
    {
        return new TypedConstantRule;
    }
}
