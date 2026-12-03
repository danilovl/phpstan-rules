<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class MultilineArrayEnumerationFixture
{
    public const array COMMANDS = [
        'get', 'set', 'setex', 'psetex', 'setnx', 'getset', 'getdel', 'getex', 'mget', 'mset', 'msetnx',
        'incr', 'incrby', 'incrbyfloat', 'decr', 'decrby', 'append', 'strlen', 'getrange', 'setrange'
    ];

    public const array COUNTRIES = [
        'AD' => 'AND', 'AE' => 'ARE', 'AF' => 'AFG',
        'AG' => 'ATG', 'AI' => 'AIA', 'AL' => 'ALB'
    ];

    public const array STEPS = [
        60 => 1, 360 => 5,
        1_440 => 15, 10_080 => 60
    ];

    public const array LONG = [
        'first-long-command-name', 'second-long-command-name', 'third-long-command-name', 'fourth-long-command-name', // error
        'fifth'
    ];

    /**
     * @return list<string>
     */
    public function command(string $path): array
    {
        return [
            'go',
            '--file', $path // error
        ];
    }
}
