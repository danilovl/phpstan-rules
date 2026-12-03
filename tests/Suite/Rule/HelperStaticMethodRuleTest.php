<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite\Rule;

use Danilovl\PHPStanRules\Rule\HelperStaticMethodRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<HelperStaticMethodRule>
 */
final class HelperStaticMethodRuleTest extends RuleTestCase
{
    private const string CLASS_NAME = 'Danilovl\\PHPStanRules\\Tests\\Support\\Fixture\\src\\Helper\\StringHelperFixture';

    private ?HelperStaticMethodRule $rule = null;

    public function testReportsViolations(): void
    {
        $files = [
            __DIR__ . '/../../Support/Fixture/src/Helper/StringHelperFixture.php',
            __DIR__ . '/../../Support/Fixture/src/Helper/HelperInterfaceFixture.php',
            __DIR__ . '/../../Support/Fixture/Helper/OutsideSourceHelperFixture.php',
            __DIR__ . '/../../Support/Fixture/MutablePropertyFixture.php'
        ];
        $expectedErrors = [
            [$this->message('__construct'), 7],
            [$this->message('prefix'), 14]
        ];

        $this->analyse($files, $expectedErrors);
    }

    public function testNamespaceConfigured(): void
    {
        $this->rule = new HelperStaticMethodRule(namespace: 'Utility');

        $this->analyse([__DIR__ . '/../../Support/Fixture/src/Helper/StringHelperFixture.php'], []);
    }

    private function message(string $method): string
    {
        return sprintf('Method "%s" of helper class "%s" must be static: a helper has no state and no dependencies, otherwise move it to a service.', $method, self::CLASS_NAME);
    }

    protected function getRule(): Rule
    {
        return $this->rule ?? new HelperStaticMethodRule;
    }
}
