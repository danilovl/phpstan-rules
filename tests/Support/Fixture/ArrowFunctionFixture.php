<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class ArrowFunctionFixture
{
    public function run(): void
    {
        $ids = array_map(static fn (int $id): int => $id * 2, [1, 2]);
        $names = array_map(fn (int $id): string => $this->name($id), $ids);
        $chain = fn (): string => $this->self()->name(1); // error
        $static = static fn (): string => self::create()->name(1); // error
        $multiline = fn (int $id): string => $this->name( // error
            $id
        );
        $closure = function (int $id): string {
            return $this->self()->name($id);
        };
    }

    public static function create(): self
    {
        return new self;
    }

    public function self(): self
    {
        return $this;
    }

    public function name(int $id): string
    {
        return (string) $id;
    }
}
