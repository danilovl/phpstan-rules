<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class ConditionalExpressionFixture
{
    /**
     * @param array<string, string>|null $items
     */
    public function run(?self $other, ?array $items, string $name, bool $flag): void
    {
        if ($other === null || $other->has($name)) {
            $this->take($name);
        }
        if ($other?->has($name, 'x') || $flag) { // error callInCondition
            $this->take($name);
        }
        $value = $flag ? $this->take('a' . $name) : null;
        $this->take('a' . $name); // error concatArgument
        $list = is_array($items) ? array_values(array_filter($items)) : [];
        $all = array_values(array_filter($items ?? [])); // error nestedArrayFunction
        $text = $other?->name() ?? $this->take(sprintf('%s', $name));
        $this->take(sprintf('%s', $name)); // error sprintfArgument
        $label = match (true) {
            $flag => $this->take($this->self()->name()),
            default => ''
        };
        $this->take($this->self()->name()); // error callChainArgument
        $exists = $flag && isset($items[$name . 'x']);
        $first = $items[$name . 'x'] ?? null; // error computedArrayKey
        $pair = $flag ? $this->take(new NewArgumentPair('a', 'b')) : null;
        $this->take(new NewArgumentPair('a', 'b')); // error newArgument
        $callback = static function (self $item, string $key): bool {
            return $item->has($key . 'x');
        };
        $fallback = $value ?? $callback($this, 'a' . $name);
        $mapped = array_map(fn (string $item): mixed => $this->take('a' . $item . $items[$item . 'x']), [$name]);
        $filtered = array_filter([$name], fn (string $item): bool => $this->has($item . $items[$item . 'y']));
        $both = str_starts_with('a' . $name, 'a') || str_starts_with('b' . $name, 'b');
        $single = str_starts_with('c' . $name, 'c') || $flag; // error concatArgument
        if ($other?->has($name) === false || $other?->has($name) === false) {
            $this->take($both);
        }
        $this->take([$list, $all, $text, $label, $exists, $first, $pair, $fallback, $mapped, $filtered, $single]);
    }

    public function has(string $name, string $suffix = ''): bool
    {
        return $name . $suffix !== '';
    }

    public function name(): string
    {
        return '';
    }

    public function self(): self
    {
        return $this;
    }

    private function take(mixed $value): mixed
    {
        return $value;
    }
}
