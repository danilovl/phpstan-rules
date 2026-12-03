<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Helper;

use PhpParser\Node\{
    Expr,
    Identifier
};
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

    /**
     * The chain calls this method without arguments: $queryBuilder->expr()->andX(...) has "expr".
     */
    public static function hasMethod(Expr $expr, string $method): bool
    {
        while (true) {
            if ($expr instanceof MethodCall || $expr instanceof NullsafeMethodCall) {
                $isMethod = $expr->name instanceof Identifier && $expr->name->toLowerString() === $method && $expr->getArgs() === [];
                if ($isMethod) {
                    return true;
                }

                $expr = $expr->var;

                continue;
            }

            if ($expr instanceof PropertyFetch || $expr instanceof NullsafePropertyFetch || $expr instanceof ArrayDimFetch) {
                $expr = $expr->var;

                continue;
            }

            return false;
        }
    }
}
