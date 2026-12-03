<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture\src;

interface ArrayShapeOverrideInterface
{
    /**
     * @param array<string, mixed> $options
     */
    public function build(array $options): void;
}
