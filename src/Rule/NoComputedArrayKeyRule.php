<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use Danilovl\PHPStanRules\NodeVisitor\{
    AttributeArgumentVisitor,
    ConditionalExpressionVisitor
};
use PhpParser\Node;
use PhpParser\Node\Expr\{
    ArrayDimFetch,
    ClassConstFetch,
    ConstFetch,
    FuncCall,
    MethodCall,
    NullsafeMethodCall,
    NullsafePropertyFetch,
    PropertyFetch,
    UnaryMinus,
    Variable
};
use PhpParser\Node\Expr\BinaryOp\{
    Minus,
    Plus
};
use PhpParser\Node\{
    Name,
    Scalar
};
use PhpParser\Node\Scalar\Int_;
use PhpParser\PrettyPrinter\Standard;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<ArrayDimFetch>
 */
final class NoComputedArrayKeyRule implements Rule
{
    private const string LAST_MESSAGE = 'Read the last item with array_last($array) instead of $array[array_key_last($array)] or $list[count($list) - 1].';

    private const string FIRST_MESSAGE = 'Read the first item with array_first($array) instead of $array[array_key_first($array)].';

    /**
     * @param bool $allowSingleAccess one -> from a variable ($row->id, $item->getId()) is a simple key
     * @param bool $suggestArrayEndFunctions $items[array_key_last($items)] is reported with array_last() / array_first()
     * @param bool $allowIndexOffset a variable plus or minus a number ($items[$index + 1]) is a simple key
     */
    public function __construct(
        private bool $allowSingleAccess = true,
        private bool $suggestArrayEndFunctions = true,
        private bool $allowIndexOffset = true
    ) {}

    public function getNodeType(): string
    {
        return ArrayDimFetch::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $isInAttribute = $node->getAttribute(AttributeArgumentVisitor::ATTRIBUTE) === true;
        if ($isInAttribute) {
            return [];
        }

        $isConditional = $node->getAttribute(ConditionalExpressionVisitor::ATTRIBUTE) === true;
        if ($isConditional) {
            return [];
        }

        $endFunctionMessage = $this->suggestArrayEndFunctions ? $this->endFunctionMessage($node, $scope) : null;
        if ($endFunctionMessage !== null) {
            $error = RuleErrorBuilder::message($endFunctionMessage)
                ->identifier('app.computedArrayKey')
                ->build();

            return [$error];
        }

        $key = $node->dim;
        if ($key instanceof UnaryMinus) {
            $key = $key->expr;
        }

        $isSimple = $key === null
            || $key instanceof Variable
            || $key instanceof ConstFetch
            || $key instanceof ClassConstFetch
            || $key instanceof Scalar;

        if ($isSimple) {
            return [];
        }

        // $row->id or $item->getId(): one -> from a variable reads well as a key
        $isSingleAccess = $this->allowSingleAccess && $this->isSingleAccess($key);
        if ($isSingleAccess) {
            return [];
        }

        // $records[$index + 1]: the next or previous item reads well as it is
        $isIndexOffset = $this->allowIndexOffset && $this->isIndexOffset($key);
        if ($isIndexOffset) {
            return [];
        }

        $error = RuleErrorBuilder::message('Compute the array key in a variable: only a variable, constant or literal is allowed inside [...].')
            ->identifier('app.computedArrayKey')
            ->build();

        return [$error];
    }

    /**
     * $items[array_key_last($items)], $items[array_key_first($items)] and $list[count($list) - 1] read the first or last item:
     * PHP 8.5 has array_last() and array_first() for it.
     */
    private function endFunctionMessage(ArrayDimFetch $node, Scope $scope): ?string
    {
        $key = $node->dim;
        $isWrite = $scope->isInExpressionAssign($node);
        if ($key === null || $isWrite) {
            return null;
        }

        $printer = new Standard;
        $arrayText = $printer->prettyPrintExpr($node->var);

        if ($key instanceof FuncCall && $key->name instanceof Name && count($key->getArgs()) === 1) {
            $function = $key->name->toLowerString();
            $argumentText = $printer->prettyPrintExpr($key->getArgs()[0]->value);
            $isSameArray = $argumentText === $arrayText;

            return match (true) {
                $isSameArray && $function === 'array_key_last' => self::LAST_MESSAGE,
                $isSameArray && $function === 'array_key_first' => self::FIRST_MESSAGE,
                default => null
            };
        }

        $isMinusOne = $key instanceof Minus && $key->right instanceof Int_ && $key->right->value === 1;
        if (!$isMinusOne || !$key->left instanceof FuncCall) {
            return null;
        }

        $countCall = $key->left;
        $countName = $countCall->name;
        if (!$countName instanceof Name) {
            return null;
        }

        $isCount = $countName->toLowerString() === 'count' && count($countCall->getArgs()) === 1;
        if (!$isCount) {
            return null;
        }

        $countText = $printer->prettyPrintExpr($countCall->getArgs()[0]->value);
        $arrayType = $scope->getType($node->var);
        $isList = $arrayType->isList()->yes();

        return $countText === $arrayText && $isList ? self::LAST_MESSAGE : null;
    }

    private function isIndexOffset(Node $key): bool
    {
        $isOffset = $key instanceof Plus || $key instanceof Minus;

        return $isOffset && $key->left instanceof Variable && $key->right instanceof Int_;
    }

    private function isSingleAccess(Node $key): bool
    {
        $isProperty = $key instanceof PropertyFetch || $key instanceof NullsafePropertyFetch;
        if ($isProperty) {
            return $key->var instanceof Variable;
        }

        $isMethodCall = $key instanceof MethodCall || $key instanceof NullsafeMethodCall;
        if ($isMethodCall && !$key->isFirstClassCallable()) {
            return $key->var instanceof Variable && $key->getArgs() === [];
        }

        return false;
    }
}
