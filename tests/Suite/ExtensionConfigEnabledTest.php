<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Suite;

use Danilovl\PHPStanRules\Rule\ReadonlyClassRule;
use PHPStan\Testing\PHPStanTestCase;

final class ExtensionConfigEnabledTest extends PHPStanTestCase
{
    public function testReadonlyClassEnabledByParam(): void
    {
        $container = self::getContainer();
        $rules = $container->getServicesByTag('phpstan.rules.rule');
        $ruleClasses = [];

        foreach ($rules as $rule) {
            $ruleClasses[] = get_debug_type($rule);
        }

        $this->assertContains(ReadonlyClassRule::class, $ruleClasses);
    }

    public static function getAdditionalConfigFiles(): array
    {
        return [
            __DIR__ . '/../../extension.neon',
            __DIR__ . '/../Support/Config/readonly-class-enabled.neon'
        ];
    }
}
