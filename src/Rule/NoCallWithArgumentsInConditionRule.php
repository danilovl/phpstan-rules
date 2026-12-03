<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use Danilovl\PHPStanRules\Helper\ArgumentHelper;
use Danilovl\PHPStanRules\NodeVisitor\ConditionalExpressionVisitor;
use PhpParser\Node;
use PhpParser\Node\Expr\{
    ArrowFunction,
    Closure,
    Match_,
    MethodCall,
    NullsafeMethodCall,
    StaticCall,
    Ternary,
    Variable
};
use PhpParser\Node\Stmt\{
    Do_,
    ElseIf_,
    Foreach_,
    If_,
    Switch_,
    While_
};
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * Built-in functions (is_string(), count(), in_array()) stay allowed, method calls with arguments are not.
 *
 * @implements Rule<Node>
 */
final class NoCallWithArgumentsInConditionRule implements Rule
{
    /**
     * @param bool $allowSimpleCall one -> from a variable with one plain argument ($items->contains($item)) may stay in the condition
     */
    public function __construct(private bool $allowSimpleCall = true) {}

    public function getNodeType(): string
    {
        return Node::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $condition = match (true) {
            $node instanceof If_, $node instanceof ElseIf_, $node instanceof While_, $node instanceof Do_, $node instanceof Ternary, $node instanceof Match_, $node instanceof Switch_ => $node->cond,
            $node instanceof Foreach_ => $node->expr,
            default => null
        };

        if ($condition === null) {
            return [];
        }

        $hasCallWithArguments = $this->containsCallWithArguments($condition);
        if (!$hasCallWithArguments) {
            return [];
        }

        $error = RuleErrorBuilder::message('Assign the result of a method call with arguments to a variable before using it in a control structure.')
            ->identifier('app.callInCondition')
            ->line($condition->getStartLine())
            ->build();

        return [$error];
    }

    /**
     * $collection->contains($item): one -> from a variable and one plain argument reads well inside the condition.
     */
    private function isSimpleCall(Node $node): bool
    {
        $isInstanceCall = $node instanceof MethodCall || $node instanceof NullsafeMethodCall;
        if (!$isInstanceCall || !$node->var instanceof Variable) {
            return false;
        }

        $args = $node->getArgs();
        if (count($args) !== 1) {
            return false;
        }

        return ArgumentHelper::isSimpleValue($args[0]->value);
    }

    private function containsCallWithArguments(Node $node): bool
    {
        // a call that runs only under a condition ($a === null || $a->has($b)) cannot be moved before the statement
        $isConditional = $node->getAttribute(ConditionalExpressionVisitor::ATTRIBUTE) === true;
        if ($node instanceof Closure || $node instanceof ArrowFunction || $isConditional) {
            return false;
        }

        $isMethodCall = $node instanceof MethodCall || $node instanceof NullsafeMethodCall || $node instanceof StaticCall;

        if ($isMethodCall && !$node->isFirstClassCallable() && count($node->getArgs()) > 0) {
            $isSimpleCall = $this->allowSimpleCall && $this->isSimpleCall($node);

            return !$isSimpleCall;
        }

        foreach ($node->getSubNodeNames() as $name) {
            $subNode = $node->{$name};
            $children = is_array($subNode) ? $subNode : [$subNode];

            foreach ($children as $child) {
                if (!$child instanceof Node) {
                    continue;
                }

                $hasCallWithArguments = $this->containsCallWithArguments($child);
                if ($hasCallWithArguments) {
                    return true;
                }
            }
        }

        return false;
    }
}
