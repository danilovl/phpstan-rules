<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use Danilovl\PHPStanRules\NodeVisitor\{
    AttributeArgumentVisitor,
    ConditionalExpressionVisitor
};
use PhpParser\Node;
use PhpParser\Node\Expr\{
    Array_,
    FuncCall,
    MethodCall,
    NullsafeMethodCall,
    StaticCall
};
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<Array_>
 */
final class NoMultilineCallInArrayRule implements Rule
{
    private const string MESSAGE = 'Assign the result of a multi-line call to a variable before putting it into an array.';

    public function getNodeType(): string
    {
        return Array_::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $isInAttribute = $node->getAttribute(AttributeArgumentVisitor::ATTRIBUTE) === true;
        if ($isInAttribute) {
            return [];
        }

        $errors = [];
        foreach ($node->items as $item) {
            $value = $item->value;
            $isCall = $value instanceof MethodCall || $value instanceof NullsafeMethodCall || $value instanceof StaticCall || $value instanceof FuncCall;
            if (!$isCall || $value->getStartLine() === $value->getEndLine()) {
                continue;
            }

            // a call that runs only under a condition cannot be moved before the statement
            $isConditional = $value->getAttribute(ConditionalExpressionVisitor::ATTRIBUTE) === true;
            if ($isConditional) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message(self::MESSAGE)
                ->identifier('app.callInArray')
                ->line($value->getStartLine())
                ->build();
        }

        return $errors;
    }
}
