<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use Danilovl\PHPStanRules\NodeVisitor\{
    ArgumentArrayVisitor,
    ConstantArrayVisitor,
    AttributeArgumentVisitor,
    YieldArrayVisitor
};
use PhpParser\Node;
use PhpParser\Node\Expr\{
    Array_,
    ClassConstFetch,
    ConstFetch,
    New_,
    UnaryMinus
};
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Scalar\{
    Float_,
    Int_,
    String_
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
final readonly class MultilineArrayRule implements Rule
{
    private const string SINGLE_LINE_MESSAGE = 'Write a complex array on several lines, one item per line: three or more keyed items, two or more objects, two or more nested arrays or deep nesting.';

    private const string SHARED_LINE_MESSAGE = 'Write each item of a multi-line array on its own line.';

    private const string ARGUMENT_MESSAGE = 'Assign a multi-line array to a variable before passing it as an argument.';

    /**
     * @param list<string> $testPaths
     */
    public function __construct(
        private int $keyedItems = 3,
        private int $objects = 2,
        private int $nestedArrays = 2,
        private int $depth = 2,
        private int $lineLength = 120,
        private int $testKeyedItems = 5,
        private int $testObjects = 3,
        private int $testNestedArrays = 3,
        private int $testDepth = 3,
        private bool $testSharedLine = false,
        private bool $testCheckYield = false,
        private bool $testArrayArgument = true,
        private array $testPaths = ['/tests/'],
        private int $constantKeyedItems = 3,
        private int $constantObjects = 2,
        private int $constantNestedArrays = 2,
        private int $constantDepth = 2
    ) {}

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

        $file = $scope->getFile();
        $isTest = $this->isTestFile($file);
        $isYieldValue = $node->getAttribute(YieldArrayVisitor::ATTRIBUTE) === true;
        if ($isTest && $isYieldValue && !$this->testCheckYield) {
            return [];
        }

        $isSingleLine = $node->getStartLine() === $node->getEndLine();
        $isShortLine = $this->isShortLine($file, $node->getStartLine());

        // in tests a multi-line array is not written inside a call: $expected = [...]; $this->assertSame($expected, ...)
        // a named argument on its own line of a multi-line call (items: [...]) may hold a multi-line array
        $isArgument = $node->getAttribute(ArgumentArrayVisitor::ATTRIBUTE) === true
            && $node->getAttribute(ArgumentArrayVisitor::NAMED_OWN_LINE_ATTRIBUTE) !== true;
        if ($isTest && $isArgument && $this->testArrayArgument) {
            $isComplexArgument = $isSingleLine && $this->containsComplex($node, $isTest, $isShortLine);
            if (!$isSingleLine || $isComplexArgument) {
                $error = RuleErrorBuilder::message(self::ARGUMENT_MESSAGE)
                    ->identifier('app.multilineArray')
                    ->line($node->getStartLine())
                    ->build();

                return [$error];
            }
        }

        if (!$isSingleLine) {
            $isSharedLineChecked = !$isTest || $this->testSharedLine;

            return $isSharedLineChecked ? $this->sharedLineErrors($node, $file) : [];
        }

        $isComplex = $this->isComplex($node, $isTest, $isShortLine);
        if (!$isComplex) {
            return [];
        }

        $error = RuleErrorBuilder::message(self::SINGLE_LINE_MESSAGE)
            ->identifier('app.multilineArray')
            ->line($node->getStartLine())
            ->build();

        return [$error];
    }

    private function isTestFile(string $file): bool
    {
        $path = str_replace('\\', '/', $file);
        foreach ($this->testPaths as $testPath) {
            if (str_contains($path, $testPath)) {
                return true;
            }
        }

        return false;
    }

    private function isComplex(Array_ $node, bool $isTest, bool $isShortLine): bool
    {
        // an array in the value of a constant has its own limits (outside tests)
        $isConstant = !$isTest && $node->getAttribute(ConstantArrayVisitor::ATTRIBUTE) === true;
        $items = $node->items;
        $hasKey = false;
        $objectCount = 0;
        $nestedArrayCount = 0;
        foreach ($items as $item) {
            $hasKey = $hasKey || $item->key !== null;
            $isCountedObject = $this->isCountedObject($item->value, $isShortLine);
            $objectCount += $isCountedObject ? 1 : 0;
            $isNestedArray = $item->value instanceof Array_ && $item->value->items !== [];
            // in tests a short tuple of literals (['2025-03-01', 2_500]) reads well on one line and is not counted
            $isLiteralTuple = $isNestedArray && $isTest && $isShortLine && $this->isLiteralTuple($item->value);
            $nestedArrayCount += $isNestedArray && !$isLiteralTuple ? 1 : 0;
        }

        [$keyedLimit, $objectLimit, $nestedArrayLimit, $depthLimit] = match (true) {
            $isTest => [$this->testKeyedItems, $this->testObjects, $this->testNestedArrays, $this->testDepth],
            $isConstant => [$this->constantKeyedItems, $this->constantObjects, $this->constantNestedArrays, $this->constantDepth],
            default => [$this->keyedItems, $this->objects, $this->nestedArrays, $this->depth]
        };

        $itemCount = count($items);
        $isLongKeyed = $hasKey && $itemCount >= $keyedLimit;
        $hasManyObjects = $objectCount >= $objectLimit;
        $hasManyNestedArrays = $nestedArrayCount >= $nestedArrayLimit;
        $depth = $this->depth($node);
        $isDeep = $depth > $depthLimit;

        return $isLongKeyed || $hasManyObjects || $hasManyNestedArrays || $isDeep;
    }

    /**
     * An object without arguments (new stdClass) counts only when the line is too long.
     */
    private function isCountedObject(Node $value, bool $isShortLine): bool
    {
        if (!$value instanceof New_) {
            return false;
        }

        $hasArguments = $value->args !== [];
        $isAnonymousClass = $value->class instanceof Class_;

        return $hasArguments || $isAnonymousClass || !$isShortLine;
    }

    /**
     * The array or one of its nested arrays has to be written on several lines.
     */
    private function containsComplex(Array_ $node, bool $isTest, bool $isShortLine): bool
    {
        $isComplex = $this->isComplex($node, $isTest, $isShortLine);
        if ($isComplex) {
            return true;
        }

        foreach ($node->items as $item) {
            $isNestedComplex = $item->value instanceof Array_ && $this->containsComplex($item->value, $isTest, $isShortLine);
            if ($isNestedComplex) {
                return true;
            }
        }

        return false;
    }

    private function depth(Array_ $node): int
    {
        $childDepth = 0;
        foreach ($node->items as $item) {
            $value = $item->value;
            if ($value instanceof Array_ && $value->items !== []) {
                $childDepth = max($childDepth, $this->depth($value));
            }
        }

        return $childDepth + 1;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    private function sharedLineErrors(Array_ $node, string $file): array
    {
        $isEnumeration = $this->isEnumeration($node);
        $errors = [];
        $previousEndLine = null;
        foreach ($node->items as $item) {
            $startLine = $item->getStartLine();
            $isShared = $previousEndLine !== null && $startLine === $previousEndLine;
            $previousEndLine = $item->getEndLine();

            if (!$isShared) {
                continue;
            }

            $isAllowed = $isEnumeration && $this->isShortLine($file, $startLine);
            if ($isAllowed) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message(self::SHARED_LINE_MESSAGE)
                ->identifier('app.multilineArray')
                ->line($startLine)
                ->build();
        }

        return $errors;
    }

    private function isEnumeration(Array_ $node): bool
    {
        foreach ($node->items as $item) {
            $isLiteralKey = $item->key === null || $this->isLiteral($item->key);
            $isLiteralValue = $this->isLiteral($item->value);

            if (!$isLiteralKey || !$isLiteralValue) {
                return false;
            }
        }

        return $node->items !== [];
    }

    private function isLiteralTuple(Array_ $node): bool
    {
        foreach ($node->items as $item) {
            $value = $item->value instanceof UnaryMinus ? $item->value->expr : $item->value;
            $isLiteralValue = $this->isLiteral($value) || $value instanceof ConstFetch || $value instanceof ClassConstFetch;
            if ($item->key !== null || !$isLiteralValue) {
                return false;
            }
        }

        return true;
    }

    private function isLiteral(Node $node): bool
    {
        return $node instanceof String_ || $node instanceof Int_ || $node instanceof Float_;
    }

    private function isShortLine(string $file, int $line): bool
    {
        // lineLength: 0 - no line length limit, every line counts as short
        if ($this->lineLength === 0) {
            return true;
        }

        static $lines = [];

        if (!isset($lines[$file])) {
            $content = @file($file, FILE_IGNORE_NEW_LINES);
            $lines[$file] = $content === false ? [] : $content;
        }

        $lineIndex = $line - 1;
        $text = $lines[$file][$lineIndex] ?? '';
        $length = mb_strlen($text);

        return $length <= $this->lineLength;
    }
}
