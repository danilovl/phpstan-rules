<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class MultilineParametersSingleFixture
{
    public function aMethodWithAVeryLongNameAndOneParameterThatMakesTheLineLong(string $signedRequestIdentifierValue): string
    {
        return $signedRequestIdentifierValue;
    }

    /**
     * @return list<callable>
     */
    public function closures(string $prefix, string $suffix, string $separatorCharacter, string $placeholder): array
    {
        $short = static function (string $value) use ($prefix): string {
            return $prefix . $value;
        };
        $long = static function (string $value) use ($prefix, $suffix, $separatorCharacter, $placeholder, $short): string {
            return $prefix . $value . $suffix . $separatorCharacter . $placeholder . $short($value);
        };
        $split = static function (string $value) use (
            $prefix,
            $suffix,
            $separatorCharacter,
            $placeholder
        ): string {
            return $prefix . $value . $suffix . $separatorCharacter . $placeholder;
        };
        $none = static function () use ($prefix, $suffix, $separatorCharacter, $placeholder, $short, $long, $split): string {
            return $prefix . $suffix . $separatorCharacter . $placeholder . $short('') . $long('') . $split('');
        };

        $singleUse = static function (MultilineParametersSingleFixture $multilineParametersSingleFixture) use ($placeholder): string {
            return $placeholder . $multilineParametersSingleFixture::class;
        };

        return [$short, $long, $split, $none, $singleUse];
    }
}
