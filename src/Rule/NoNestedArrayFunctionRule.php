<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use Danilovl\PHPStanRules\Helper\ArgumentHelper;
use Danilovl\PHPStanRules\NodeVisitor\{
    AttributeArgumentVisitor,
    ConditionalExpressionVisitor
};
use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<FuncCall>
 */
final class NoNestedArrayFunctionRule implements Rule
{
    /**
     * @param bool $allowOnOwnLine an argument on its own line of a multi-line call may be array_*()
     */
    public function __construct(private bool $allowOnOwnLine = true) {}

    public function getNodeType(): string
    {
        return FuncCall::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $isInAttribute = $node->getAttribute(AttributeArgumentVisitor::ATTRIBUTE) === true;
        if ($isInAttribute) {
            return [];
        }

        if ($node->isFirstClassCallable()) {
            return [];
        }

        $errors = [];
        foreach ($node->getArgs() as $arg) {
            $value = $arg->value;
            $isConditional = $value->getAttribute(ConditionalExpressionVisitor::ATTRIBUTE) === true;
            if ($isConditional) {
                continue;
            }

            if (!$value instanceof FuncCall || !$value->name instanceof Name) {
                continue;
            }

            if (!str_starts_with($value->name->toLowerString(), 'array_')) {
                continue;
            }

            $isOnOwnLine = $this->allowOnOwnLine && ArgumentHelper::isOnOwnLine($node, $arg);
            if ($isOnOwnLine) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message('Assign the result of an array_*() function to a variable before passing it to another function.')
                ->identifier('app.nestedArrayFunction')
                ->line($value->getStartLine())
                ->build();
        }

        return $errors;
    }
}
