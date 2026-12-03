<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use ArrayObject;

final class SimpleCallInConditionFixture
{
    /**
     * @param ArrayObject<int, string> $original
     */
    public function run(ArrayObject $original, ?self $other, string $name): int
    {
        if ($original->offsetExists(1)) {
            return 1;
        }
        if ($this->has($name)) {
            return 2;
        }
        if ($other?->has('a')) {
            return 3;
        }
        if ($this->self()->has($name)) { // error: chain
            return 4;
        }
        if (self::check($name)) { // error: static call
            return 5;
        }
        if ($this->has($name . 'x')) { // error: argument is computed
            return 6;
        }
        if ($this->has($name, 'x')) { // error: two arguments
            return 7;
        }

        return 0;
    }

    public static function check(string $name): bool
    {
        return $name !== '';
    }

    public function has(string $name, string $suffix = ''): bool
    {
        return $name . $suffix !== '';
    }

    public function self(): self
    {
        return $this;
    }
}
