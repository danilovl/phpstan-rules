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
        $options = ['constraints' => ['not_blank', 'length']]; // error
        $nested = [[1, 2], [3, 4]]; // error
        $objects = [new stdClass, new stdClass]; // error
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

        return [$methods, $pair, $row, $options, $nested, $objects, $single, $empty, $shared, $multiline];
    }
}
