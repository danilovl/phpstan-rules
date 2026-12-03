<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use RuntimeException;

final class BlankLineBeforeIfFixture
{
    public function run(string $name, ?int $id): void
    {
        if ($name === '') {
            return;
        }

        $category = $this->find($id);
        if ($name === '' || $category === null) { // error in strict mode
            throw new RuntimeException('Required.');
        }

        $isValid = $this->find($id) !== null;
        if ($isValid) {
            return;
        }

        $this->find($id);
        if ($id === null) { // error
            return;
        }

        $value = $this->find($id);

        if ($value === null || $name === '') {
            return;
        }
    }

    private function find(?int $id): ?int
    {
        return $id;
    }
}
