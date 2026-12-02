<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use RuntimeException;

final class ConcatArgumentFixture
{
    public function run(string $name): void
    {
        $message = 'User ' . $name;
        $this->log($message);
        $this->log('User ' . $name); // error
        $this->log("User {$name}");

        throw new RuntimeException('User ' . $name); // error
    }

    private function log(string $message): void {}
}
