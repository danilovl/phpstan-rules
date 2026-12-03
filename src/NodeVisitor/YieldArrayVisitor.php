<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\NodeVisitor;

use PhpParser\{
    Node,
    NodeVisitorAbstract
};
use PhpParser\Node\Expr\{
    Array_,
    Yield_
};

/**
 * Marks an array that is the value of a yield (a data provider case), PHPStan nodes have no parent.
 */
final class YieldArrayVisitor extends NodeVisitorAbstract
{
    public const string ATTRIBUTE = 'danilovlYieldValue';

    public function enterNode(Node $node): null
    {
        if ($node instanceof Yield_ && $node->value instanceof Array_) {
            $node->value->setAttribute(self::ATTRIBUTE, true);
        }

        return null;
    }
}
