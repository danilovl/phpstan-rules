<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use Danilovl\PHPStanRules\Helper\CallChainHelper;
use PhpParser\Node;
use PhpParser\Node\Expr\ArrowFunction;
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
    public function getNodeType(): string
    {
        return ArrowFunction::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $message = null;
        $callCount = CallChainHelper::countCalls($node->expr);

        if ($node->getStartLine() !== $node->getEndLine()) {
            $message = 'Arrow function spans several lines: use a closure or move the logic into a method.';
        } elseif ($callCount >= 2) {
            $message = 'Arrow function returns a call chain: move the logic into a method and call it from the arrow function.';
        }

        if ($message === null) {
            return [];
        }

        $error = RuleErrorBuilder::message($message)
            ->identifier('app.arrowFunction')
            ->line($node->getStartLine())
            ->build();

        return [$error];
    }
}
