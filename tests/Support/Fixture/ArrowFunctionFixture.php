<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class ArrowFunctionFixture
{
    public function run(): void
    {
        $ids = array_map(static fn (int $id): int => $id * 2, [1, 2]);
        $names = array_map(fn (int $id): string => $this->name($id), $ids);
        $chain = fn (): string => $this->self()->name(1);
        $static = static fn (): string => self::create()->name(1);
        $multiline = fn (int $id): string => $this->name( // error
            $id
        );
        $closure = function (int $id): string {
            return $this->self()->name($id);
        };
        $match = fn (int $id): string => match ($id) {
            1 => 'one',
            default => $this->name($id)
        };
        $created = static fn (int $id): string => (new self)->name($id);
        $rows = array_map(static fn (int $id): array => [
            'id' => $id,
            'name' => (string) $id
        ], [1, 2]);
        $longChain = static fn (int $id): string => (new self)->self()->name($id);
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
