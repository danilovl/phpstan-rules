<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class MultilineParametersFixture
{
    public function pair(int $id, string $name): void {}

    public function three(int $id, string $name, bool $isActive): void {} // error

    public function perRow(
        int $id,
        string $name,
        bool $isActive
    ): void {}

    public function long(string $signedRequestIdentifier, ?string $sandboxDatabaseReferenceValue = null): string // error
    {
        return $signedRequestIdentifier . $sandboxDatabaseReferenceValue;
    }

    public function mixed(
        int $id, string $name,
        bool $isActive
    ): void {} // error above
}
