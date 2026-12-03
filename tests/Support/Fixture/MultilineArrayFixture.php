<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use stdClass;

final class MultilineArrayFixture
{
    /**
     * @return list<mixed>
     */
    public function run(int $id, string $name): array
    {
        $methods = ['GET', 'POST', 'PUT', 'DELETE'];
        $pair = ['id' => $id, 'name' => $name];
        $row = ['id' => $id, 'name' => $name, 'categoryId' => null]; // error
        $options = ['constraints' => ['not_blank', 'length']];
        $safe = ['is_safe' => ['html']];
        $filter = ['options' => ['min_range' => $id]];
        $events = [['onKernelController', 10]];
        $callable = [new stdClass, 'method'];
        $nested = [[1, 2], [3, 4]]; // error
        $objects = [new stdClass, new stdClass];
        $deep = ['checks' => ['payments' => ['type' => 'custom']]]; // error
        $single = [new stdClass];
        $empty = ['items' => []];
        $shared = [
            new stdClass, new stdClass // error
        ];
        $multiline = [
            'id' => $id,
            'name' => $name,
            'constraints' => [
                new stdClass,
                new stdClass
            ]
        ];
        $withArguments = [new NewArgumentPair('a'), new NewArgumentPair('b')]; // error
        $anonymous = [new class() {}, new class() {}]; // error
        $longLine = [new stdClass, new stdClass, new stdClass, new stdClass, new stdClass, new stdClass, new stdClass, new stdClass]; // error

        return [$methods, $pair, $row, $options, $safe, $filter, $events, $callable, $nested, $objects, $deep, $single, $empty, $shared, $multiline, $withArguments, $anonymous, $longLine];
    }
}
