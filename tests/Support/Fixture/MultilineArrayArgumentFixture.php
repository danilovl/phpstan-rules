<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class MultilineArrayArgumentFixture
{
    public function run(): void
    {
        $this->take(['a', 'b']);
        $this->take([['a' => 0], ['a' => 1], ['a' => 2], ['a' => 3]]); // error: complex array as an argument
        $this->take([ // error: multi-line array as an argument
            'name' => 'Lidl',
            'type' => 'shop'
        ]);
        $expected = [
            [0, 400.0],
            [1, 400.0]
        ];
        $this->take($expected);
        $this->take(['items' => [['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5]]]); // error: a nested array is complex
        $this->take(
            value: [
                'name' => 'Lidl',
                'type' => 'shop'
            ]
        );
    }

    private function take(mixed $value): void {}
}
