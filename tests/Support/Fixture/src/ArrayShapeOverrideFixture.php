<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture\src;

final class ArrayShapeOverrideFixture implements ArrayShapeOverrideInterface
{
    /**
     * @param array{user: string, event: string} $options
     */
    public function build(array $options): void {}

    /**
     * @param array{user: string, event: string} $options
     */
    public function own(array $options): void {} // error
}
