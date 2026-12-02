<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use SensitiveParameter;

final class SingleParameterWithAttribute
{
    public function __construct(
        #[SensitiveParameter]
        public string $password
    ) {}
}
