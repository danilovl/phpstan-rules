<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

interface UntypedInterfaceConstantFixture
{
    public const string TYPED = 'typed';

    public const UNTYPED = 'untyped'; // error
}
