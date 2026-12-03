<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

final class SingleServiceParameterOnOneLine
{
    public function __construct(private SingleParameterOnOneLine $singleParameterOnOneLine) {}

    public function service(): SingleParameterOnOneLine
    {
        return $this->singleParameterOnOneLine;
    }
}
