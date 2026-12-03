<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Helper;

use PhpParser\Node\{
    Arg,
    Expr,
    Scalar
};
use PhpParser\Node\Expr\{
    ArrayDimFetch,
    CallLike,
    Cast,
    ClassConstFetch,
    ConstFetch,
    FuncCall,
    MethodCall,
    New_,
    NullsafeMethodCall,
    NullsafePropertyFetch,
    PropertyFetch,
    StaticCall,
    StaticPropertyFetch,
    UnaryMinus,
    UnaryPlus,
    Variable
};

final class ArgumentHelper
{
    /**
     * The argument starts on a later line than the previous argument or the called name:
     * the call is written on several lines with this argument on its own line.
     */
    public static function isOnOwnLine(CallLike $call, Arg $arg): bool
    {
        $previousEndLine = self::nameEndLine($call);
        foreach ($call->getArgs() as $candidate) {
            if ($candidate === $arg) {
                return $arg->getStartLine() > $previousEndLine;
            }

            $previousEndLine = $candidate->getEndLine();
        }

        return false;
    }

    /**
     * A value without calls: a variable, a property, an array item, a constant, a literal or a cast of them.
     */
    public static function isSimpleValue(Expr $expr): bool
    {
        if ($expr instanceof Variable || $expr instanceof Scalar || $expr instanceof ConstFetch || $expr instanceof ClassConstFetch) {
            return true;
        }

        if ($expr instanceof UnaryMinus || $expr instanceof UnaryPlus || $expr instanceof Cast) {
            return self::isSimpleValue($expr->expr);
        }

        if ($expr instanceof PropertyFetch || $expr instanceof NullsafePropertyFetch) {
            return self::isSimpleValue($expr->var);
        }

        if ($expr instanceof StaticPropertyFetch) {
            return true;
        }

        if ($expr instanceof ArrayDimFetch) {
            $isSimpleKey = $expr->dim === null || self::isSimpleValue($expr->dim);

            return $isSimpleKey && self::isSimpleValue($expr->var);
        }

        return false;
    }

    private static function nameEndLine(CallLike $call): int
    {
        return match (true) {
            $call instanceof MethodCall, $call instanceof NullsafeMethodCall, $call instanceof StaticCall, $call instanceof FuncCall => $call->name->getEndLine(),
            $call instanceof New_ => $call->class->getEndLine(),
            default => $call->getStartLine()
        };
    }
}
