<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite;

use Danilovl\PHPStanRules\Rule\{
    MultilineArrayRule,
    NoSprintfArgumentRule,
    TestMethodNameLengthRule
};
use PHPStan\Testing\PHPStanTestCase;
use ReflectionProperty;

final class ExtensionConfigConfiguredTest extends PHPStanTestCase
{
    public function testRulesSwitchedOffByParams(): void
    {
        $ruleClasses = $this->getRegisteredRuleClasses();

        $this->assertNotContains(NoSprintfArgumentRule::class, $ruleClasses);
        $this->assertNotContains(MultilineArrayRule::class, $ruleClasses);
        $this->assertContains(TestMethodNameLengthRule::class, $ruleClasses);
    }

    public function testRuleSettingsPassedFromParams(): void
    {
        $rule = self::getContainer()->getByType(TestMethodNameLengthRule::class);
        $maxLength = new ReflectionProperty(TestMethodNameLengthRule::class, 'maxLength');

        $this->assertSame(60, $maxLength->getValue($rule));
    }

    public static function getAdditionalConfigFiles(): array
    {
        return [
            __DIR__ . '/../../extension.neon',
            __DIR__ . '/../Support/Config/rules-configured.neon'
        ];
    }

    /**
     * @return list<string>
     */
    private function getRegisteredRuleClasses(): array
    {
        $rules = self::getContainer()->getServicesByTag('phpstan.rules.rule');
        $ruleClasses = [];

        foreach ($rules as $rule) {
            $ruleClasses[] = get_debug_type($rule);
        }

        return $ruleClasses;
    }
}
