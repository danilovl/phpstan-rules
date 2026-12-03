<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use DateTimeImmutable;
use PhpParser\Node\{
    Arg,
    Param
};
use PhpParser\Node\Expr\{Array_, Variable}; // error: one line
use PhpParser\Node\Scalar\{
    Float_,
    Int_}; // error above: "};" is not on its own line
use PhpParser\Node\Stmt\{Class_,
    Echo_
}; // error above: the first name is on the line of "{"
use PhpParser\Node\Name\{
    FullyQualified, Relative
}; // error above: two names on one line

final class GroupUseFixture
{
    /**
     * @return list<class-string>
     */
    public function classes(): array
    {
        return [
            DateTimeImmutable::class,
            Arg::class,
            Param::class,
            Array_::class,
            Variable::class,
            Float_::class,
            Int_::class,
            Class_::class,
            Echo_::class,
            FullyQualified::class,
            Relative::class
        ];
    }
}
