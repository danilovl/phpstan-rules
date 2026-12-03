<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use Deprecated;
use Override;

final class MultilineParametersFixture
{
    public function pair(int $id, string $name): void {}

    public function three(int $id, string $name, bool $isActive): void {} // error with parameters: 3

    public function perRow(
        int $id,
        string $name,
        bool $isActive
    ): void {}

    public function long(string $signedRequestIdentifier, ?string $sandboxDatabaseReferenceValue = null): string // error
    {
        return $signedRequestIdentifier . $sandboxDatabaseReferenceValue;
    }

    #[Override]
    public function __toString(): string
    {
        return '';
    }

    #[Deprecated]
    public function withAttribute(int $id, string $name, bool $isActive): void {}

    public function mixed(
        int $id, string $name,
        bool $isActive
    ): void {} // error above
}
