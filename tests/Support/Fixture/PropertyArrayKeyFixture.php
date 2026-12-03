<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class PropertyArrayKeyFixture
{
    public string $id = 'a';

    /**
     * @param array<string, int> $items
     */
    public function run(array $items, self $row, ?self $other): ?int
    {
        $items[$row->id] = 1;
        $items[$this->id] = 2;
        $items[$row->getId()] = 3;
        $value = $items[$other?->id] ?? null;
        $items[$row->self()->id] = 4; // error: chain
        $items[$row->key('a')] = 5; // error: method with an argument

        return $value;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function self(): self
    {
        return $this;
    }

    public function key(string $suffix): string
    {
        return $this->id . $suffix;
    }
}
