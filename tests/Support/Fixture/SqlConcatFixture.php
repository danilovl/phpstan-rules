<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class SqlConcatFixture
{
    public function run(string $productName, string $dql): void
    {
        $this->addSelect('MAX(' . $productName . ') AS productName');
        $this->addSelect('(' . $dql . ') AS HIDDEN popularCount');
        $this->addSelect('product.name = ' . $productName); // error
    }

    private function addSelect(string $select): void {}
}
