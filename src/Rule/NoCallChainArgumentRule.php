<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use Danilovl\PHPStanRules\Helper\CallChainHelper;
use PhpParser\Node;
use PhpParser\Node\Expr\CallLike;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<CallLike>
 */
final class NoCallChainArgumentRule implements Rule
{
    public function getNodeType(): string
    {
        return CallLike::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if ($node->isFirstClassCallable()) {
            return [];
        }

        $errors = [];
        foreach ($node->getArgs() as $arg) {
            $callCount = CallChainHelper::countCalls($arg->value);
            if ($callCount < 2) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message('Assign the result of a call chain to a variable before passing it as an argument.')
                ->identifier('app.callChainArgument')
                ->line($arg->getStartLine())
                ->build();
        }

        return $errors;
    }
}
