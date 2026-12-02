<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\Expr\{
    Array_,
    New_
};
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    IdentifierRuleError,
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<Array_>
 */
final class MultilineArrayRule implements Rule
{
    private const int KEYED_ITEM_LIMIT = 3;

    private const int OBJECT_ITEM_LIMIT = 2;

    private const string SINGLE_LINE_MESSAGE = 'Write an array with a nested array, with objects or with three or more keyed items on several lines, one item per line.';

    private const string SHARED_LINE_MESSAGE = 'Write each item of a multi-line array on its own line.';

    public function getNodeType(): string
    {
        return Array_::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $isSingleLine = $node->getStartLine() === $node->getEndLine();
        if (!$isSingleLine) {
            return $this->sharedLineErrors($node);
        }

        $items = $node->items;
        $itemCount = count($items);
        $hasKey = false;
        $hasNestedArray = false;
        $hasObject = false;
        foreach ($items as $item) {
            $hasKey = $hasKey || $item->key !== null;
            $isNestedArray = $item->value instanceof Array_ && $item->value->items !== [];
            $hasNestedArray = $hasNestedArray || $isNestedArray;
            $hasObject = $hasObject || $item->value instanceof New_;
        }

        $isLongKeyed = $hasKey && $itemCount >= self::KEYED_ITEM_LIMIT;
        $isObjectList = $hasObject && $itemCount >= self::OBJECT_ITEM_LIMIT;

        if (!$isLongKeyed && !$hasNestedArray && !$isObjectList) {
            return [];
        }

        $error = RuleErrorBuilder::message(self::SINGLE_LINE_MESSAGE)
            ->identifier('app.multilineArray')
            ->line($node->getStartLine())
            ->build();

        return [$error];
    }

    /**
     * @return list<IdentifierRuleError>
     */
    private function sharedLineErrors(Array_ $node): array
    {
        $errors = [];
        $previousEndLine = null;
        foreach ($node->items as $item) {
            $startLine = $item->getStartLine();

            if ($previousEndLine !== null && $startLine === $previousEndLine) {
                $errors[] = RuleErrorBuilder::message(self::SHARED_LINE_MESSAGE)
                    ->identifier('app.multilineArray')
                    ->line($startLine)
                    ->build();
            }

            $previousEndLine = $item->getEndLine();
        }

        return $errors;
    }
}
