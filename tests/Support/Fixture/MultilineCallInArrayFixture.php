<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class MultilineCallInArrayFixture
{
    /**
     * @return list<mixed>
     */
    public function run(bool $flag): array
    {
        $single = [$this->record('a', 'b')];
        $object = [new NewArgumentPair(
            'a',
            'b'
        )];
        $record = $this->record(
            'a',
            'b'
        );
        $fromVariable = ['transactions' => [$record]];
        $inline = ['transactions' => [$this->record( // error
            'a',
            'b'
        )]];
        $conditional = $flag ? [] : [$this->record(
            'a',
            'b'
        )];
        $static = [self::create( // error
            'a'
        )];

        return [$single, $object, $fromVariable, $inline, $conditional, $static];
    }

    public function record(string $first, string $second = ''): string
    {
        return $first . $second;
    }

    public static function create(string $name): string
    {
        return $name;
    }
}
