<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite;

use Danilovl\PHPStanRules\Rule\{
    NoArrayShapeRule,
    NoSprintfArgumentRule,
    ReadonlyClassRule
};
use PHPStan\Testing\PHPStanTestCase;

final class ExtensionConfigTest extends PHPStanTestCase
{
    public function testOptionalRulesOffByDefault(): void
    {
        $ruleClasses = $this->getRegisteredRuleClasses();

        $this->assertContains(NoSprintfArgumentRule::class, $ruleClasses);
        $this->assertNotContains(ReadonlyClassRule::class, $ruleClasses);
        $this->assertNotContains(NoArrayShapeRule::class, $ruleClasses);
    }

    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../../extension.neon'];
    }

    /**
     * @return list<string>
     */
    private function getRegisteredRuleClasses(): array
    {
        $container = self::getContainer();
        $rules = $container->getServicesByTag('phpstan.rules.rule');
        $ruleClasses = [];

        foreach ($rules as $rule) {
            $ruleClasses[] = get_debug_type($rule);
        }

        return $ruleClasses;
    }
}
