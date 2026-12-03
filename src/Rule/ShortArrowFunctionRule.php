<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\Expr\{
    Array_,
    ArrowFunction,
    Match_
};
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<ArrowFunction>
 */
final class ShortArrowFunctionRule implements Rule
{
    private const string MESSAGE = 'Arrow function spans several lines: use a closure or move the logic into a method.';

    public function getNodeType(): string
    {
        return ArrowFunction::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        // a one-line arrow function is fine, also with a call chain: fn (Analytics $entry): ?int => $entry->getProduct()?->getId()
        $isOneLine = $node->getStartLine() === $node->getEndLine();
        // a match or an array literal keeps its items one per line, so fn (...) => [ ... ] may span several lines
        $isBlockExpression = $node->expr instanceof Match_ || $node->expr instanceof Array_;
        if ($isOneLine || $isBlockExpression) {
            return [];
        }

        $error = RuleErrorBuilder::message(self::MESSAGE)
            ->identifier('app.arrowFunction')
            ->line($node->getStartLine())
            ->build();

        return [$error];
    }
}
