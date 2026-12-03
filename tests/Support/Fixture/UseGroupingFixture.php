<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Tests\Support\Fixture;

use DateTimeImmutable;
use DateTimeZone;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Param; // error: PhpParser\Node\Arg above
use PhpParser\Node\Scalar\{
    Float_,
    Int_
};
use PhpParser\Node\Scalar\String_; // error: the group above
use PhpParser\Node\Stmt\Class_;
use function sprintf;
use function str_contains;

final class UseGroupingFixture
{
    /**
     * @return list<string>
     */
    public function classes(): array
    {
        $names = [
            DateTimeImmutable::class,
            DateTimeZone::class,
            Node::class,
            Arg::class,
            Variable::class,
            Param::class,
            Float_::class,
            Int_::class,
            String_::class,
            Class_::class
        ];
        $text = sprintf('%d', count($names));

        return str_contains($text, '1') ? $names : [];
    }
}
