<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\NodeVisitor;

use PhpParser\{
    Node,
    NodeFinder,
    NodeVisitorAbstract
};
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Stmt\{
    ClassConst,
    Const_
};

/**
 * Marks every array in the value of a constant (private const array MAP = [...]), so it can have its own limits.
 */
final class ConstantArrayVisitor extends NodeVisitorAbstract
{
    public const string ATTRIBUTE = 'danilovlConstantArray';

    public function enterNode(Node $node): null
    {
        if (!$node instanceof ClassConst && !$node instanceof Const_) {
            return null;
        }

        $nodeFinder = new NodeFinder;
        foreach ($node->consts as $const) {
            $arrays = $nodeFinder->findInstanceOf([$const->value], Array_::class);
            foreach ($arrays as $array) {
                $array->setAttribute(self::ATTRIBUTE, true);
            }
        }

        return null;
    }
}
