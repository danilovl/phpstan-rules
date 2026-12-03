<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\NodeVisitor;

use PhpParser\{
    Node,
    NodeVisitorAbstract
};
use PhpParser\Node\Expr\{
    ArrowFunction,
    BinaryOp,
    CallLike,
    Closure,
    Match_,
    Ternary
};

/**
 * Marks nodes that cannot be moved into a variable before their statement without changing the logic:
 * - the right side of &&, ||, ??, and, or; the branches of ?:; the arms of match: they run only under a condition
 *   ($a === null || $a->has($b));
 * - the body of an arrow function: it runs only when the function is called and uses its parameters
 *   (fn (Game $game) => $ids[$game->getId()]);
 * - the left side of &&, ||, ??, and, or when the right side also calls something: the condition stays written
 *   in one place instead of half in a variable and half inline (validate($start) === false || validate($end) === false).
 */
final class ConditionalExpressionVisitor extends NodeVisitorAbstract
{
    public const string ATTRIBUTE = 'danilovlConditional';

    public function enterNode(Node $node): null
    {
        $conditionalParts = match (true) {
            $node instanceof BinaryOp\BooleanAnd, $node instanceof BinaryOp\BooleanOr, $node instanceof BinaryOp\LogicalAnd,
            $node instanceof BinaryOp\LogicalOr, $node instanceof BinaryOp\Coalesce => [$node->right],
            $node instanceof Ternary => [$node->if, $node->else],
            $node instanceof Match_ => $node->arms,
            $node instanceof ArrowFunction => [$node->expr],
            default => []
        };

        $isChain = $node instanceof BinaryOp\BooleanAnd || $node instanceof BinaryOp\BooleanOr || $node instanceof BinaryOp\LogicalAnd
            || $node instanceof BinaryOp\LogicalOr || $node instanceof BinaryOp\Coalesce;
        if ($isChain && $this->containsCall($node->right)) {
            $conditionalParts[] = $node->left;
        }

        foreach ($conditionalParts as $part) {
            if ($part instanceof Node) {
                $this->mark($part);
            }
        }

        return null;
    }

    private function containsCall(Node $node): bool
    {
        if ($node instanceof Closure || $node instanceof ArrowFunction) {
            return false;
        }

        if ($node instanceof CallLike) {
            return true;
        }

        foreach ($node->getSubNodeNames() as $name) {
            $subNode = $node->{$name};
            $children = is_array($subNode) ? $subNode : [$subNode];

            foreach ($children as $child) {
                if ($child instanceof Node && $this->containsCall($child)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function mark(Node $node): void
    {
        $node->setAttribute(self::ATTRIBUTE, true);

        // a closure has its own statements: code inside it can be moved into a variable there;
        // a nested arrow function marks its own body when the visitor enters it
        if ($node instanceof Closure || $node instanceof ArrowFunction) {
            return;
        }

        foreach ($node->getSubNodeNames() as $name) {
            $subNode = $node->{$name};
            $children = is_array($subNode) ? $subNode : [$subNode];

            foreach ($children as $child) {
                if ($child instanceof Node) {
                    $this->mark($child);
                }
            }
        }
    }
}
