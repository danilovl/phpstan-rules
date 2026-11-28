<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Helper;

use PhpParser\Node\Expr;
use PhpParser\Node\Expr\{
    ArrayDimFetch,
    FuncCall,
    MethodCall,
    New_,
    NullsafeMethodCall,
    NullsafePropertyFetch,
    PropertyFetch,
    StaticCall
};

final class CallChainHelper
{
    public static function countCalls(Expr $expr): int
    {
        $count = 0;

        while (true) {
            if ($expr instanceof MethodCall || $expr instanceof NullsafeMethodCall) {
                $count++;
                $expr = $expr->var;

                continue;
            }

            if ($expr instanceof PropertyFetch || $expr instanceof NullsafePropertyFetch || $expr instanceof ArrayDimFetch) {
                $expr = $expr->var;

                continue;
            }

            if ($expr instanceof FuncCall || $expr instanceof StaticCall || $expr instanceof New_) {
                $count++;
            }

            return $count;
        }
    }
}
