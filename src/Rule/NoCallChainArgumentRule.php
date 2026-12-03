<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use Danilovl\PHPStanRules\NodeVisitor\{
    AttributeArgumentVisitor,
    ConditionalExpressionVisitor
};
use Danilovl\PHPStanRules\Helper\{
    ArgumentHelper,
    CallChainHelper
};
use PhpParser\Node;
use PhpParser\Node\Expr;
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
    /**
     * @param int $ownLineCalls an argument on its own line of a multi-line call may be a chain of up to this many calls
     * @param list<string> $queryExpressionMethods a chain with one of these methods (Doctrine $qb->expr()) is not checked
     * @param int $inlineCalls a chain of up to this many calls may stay in place: $a->set($b->getProduct()->getCategory())
     * @param int $inlineLineLength the line with such a chain is not longer than this; 0 - no line length limit
     */
    public function __construct(
        private int $ownLineCalls = 3,
        private array $queryExpressionMethods = ['expr'],
        private int $inlineCalls = 2,
        private int $inlineLineLength = 120
    ) {}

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
            $isConditional = $arg->value->getAttribute(ConditionalExpressionVisitor::ATTRIBUTE) === true;
            if ($isConditional) {
                continue;
            }

            $callCount = CallChainHelper::countCalls($arg->value);
            if ($callCount < 2) {
                continue;
            }

            // Doctrine query builder: ->andWhere($qb->expr()->andX($qb->expr()->gte(...), ...)) is written in place
            $isQueryExpression = $this->isQueryExpression($arg->value);
            if ($isQueryExpression) {
                continue;
            }

            $isOnOwnLine = ArgumentHelper::isOnOwnLine($node, $arg);
            if ($isOnOwnLine && $callCount <= $this->ownLineCalls) {
                continue;
            }

            // a short chain on a short line reads well in place
            $isShortChain = $callCount <= $this->inlineCalls && $this->isShortLine($scope->getFile(), $arg->getStartLine());
            if ($isShortChain) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message('Assign the result of a call chain to a variable before passing it as an argument.')
                ->identifier('app.callChainArgument')
                ->line($arg->getStartLine())
                ->build();
        }

        return $errors;
    }

    private function isShortLine(string $file, int $line): bool
    {
        if ($this->inlineLineLength === 0) {
            return true;
        }

        static $lines = [];

        if (!isset($lines[$file])) {
            $content = @file($file, FILE_IGNORE_NEW_LINES);
            $lines[$file] = $content === false ? [] : $content;
        }

        $text = $lines[$file][$line - 1] ?? '';

        return mb_strlen($text) <= $this->inlineLineLength;
    }

    private function isQueryExpression(Expr $value): bool
    {
        foreach ($this->queryExpressionMethods as $method) {
            $hasMethod = CallChainHelper::hasMethod($value, mb_strtolower($method));
            if ($hasMethod) {
                return true;
            }
        }

        return false;
    }
}
