<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use Danilovl\PHPStanRules\NodeVisitor\{
    AttributeArgumentVisitor,
    ConditionalExpressionVisitor
};
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Expr\BinaryOp\Concat;
use PhpParser\Node\Expr\CallLike;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<CallLike>
 */
final class NoConcatArgumentRule implements Rule
{
    /**
     * A concatenation with a string like ') AS HIDDEN total' or 'MAX(' builds SQL / DQL and stays in the call.
     */
    private const string SQL_PATTERN = '/\\b(SELECT|FROM|WHERE|JOIN|GROUP BY|ORDER BY|HAVING|AS|HIDDEN|DISTINCT|COUNT|SUM|MAX|MIN|AVG|IDENTITY|COALESCE|CASE WHEN|IS NULL|IS NOT NULL|IN|LIKE|BETWEEN|AND|OR)\\b/';

    public function __construct(private bool $allowSql = true) {}

    public function getNodeType(): string
    {
        return CallLike::class;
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

            if (!$value instanceof Concat) {
                continue;
            }

            $isSql = $this->allowSql && $this->isSql($value);
            if ($isSql) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message('Assign the concatenated string to a variable before passing it as an argument.')
                ->identifier('app.concatArgument')
                ->line($value->getStartLine())
                ->build();
        }

        return $errors;
    }

    private function isSql(Expr $expr): bool
    {
        if ($expr instanceof Concat) {
            return $this->isSql($expr->left) || $this->isSql($expr->right);
        }

        return $expr instanceof String_ && preg_match(self::SQL_PATTERN, $expr->value) === 1;
    }
}
