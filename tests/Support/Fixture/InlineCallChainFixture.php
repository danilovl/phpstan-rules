<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class InlineCallChainFixture
{
    private ?self $parent = null;

    private string $name = '';

    public function run(self $item): void
    {
        $this->setName($item->getParent()->getName()); // two calls on a short line: allowed by default
        $this->setName($item->getParent()->getParent()->getName()); // error: three calls
        $this->setNameWithSuffix($item->getParent()->getName(), 'a-rather-long-suffix-that-pushes-this-line-over-the-limit-xxxxxx'); // error: long line
    }

    public function getParent(): self
    {
        return $this->parent ?? $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setNameWithSuffix(string $name, string $suffix): void
    {
        $this->name = $name . $suffix;
    }
}
