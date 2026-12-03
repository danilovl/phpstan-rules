<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Expr\{
    ArrowFunction,
    Closure
};
use PhpParser\Node\Stmt\{
    ClassMethod,
    Function_
};
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<FunctionLike>
 */
final readonly class MultilineParametersRule implements Rule
{
    private const string MESSAGE = 'Write the parameters of a long or already split function signature one per line.';

    public function __construct(private int $lineLength = 120, private int $parameters = 0) {}

    public function getNodeType(): string
    {
        return FunctionLike::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $parameters = $node->getParams();

        // an arrow function, and a closure with use (its line is long because of the captured variables), are not checked
        $isClosureWithUse = $node instanceof Closure && $node->uses !== [];
        if ($node instanceof ArrowFunction || $isClosureWithUse) {
            return [];
        }

        $startLine = $this->declarationLine($node);
        $parameterCount = count($parameters);
        // a single parameter is never moved to its own line
        if ($parameterCount <= 1) {
            return [];
        }

        $lines = [$startLine => true];
        $isPerRow = true;
        $isOneLine = true;
        foreach ($parameters as $parameter) {
            $parameterLine = $parameter->var->getStartLine();
            $isOneLine = $isOneLine && $parameterLine === $startLine;

            if (isset($lines[$parameterLine])) {
                $isPerRow = false;
            }

            $lines[$parameterLine] = true;
        }

        if ($isPerRow) {
            return [];
        }

        $isTooMany = $this->parameters > 0 && $parameterCount >= $this->parameters;
        $signatureLength = $this->signatureLength($startLine, $scope);
        // lineLength: 0 - no line length limit, only an already split signature or the parameter count is checked
        $isTooLong = $this->lineLength > 0 && $signatureLength > $this->lineLength;

        if ($isOneLine && !$isTooMany && !$isTooLong) {
            return [];
        }

        $error = RuleErrorBuilder::message(self::MESSAGE)
            ->identifier('app.multilineParameters')
            ->line($startLine)
            ->build();

        return [$error];
    }

    private function declarationLine(FunctionLike $node): int
    {
        $isNamed = $node instanceof ClassMethod || $node instanceof Function_;

        return $isNamed ? $node->name->getStartLine() : $node->getStartLine();
    }

    private function signatureLength(int $line, Scope $scope): int
    {
        $file = $scope->getFile();
        if (!is_file($file)) {
            return 0;
        }

        $source = file($file);
        if ($source === false) {
            return 0;
        }

        $lineIndex = $line - 1;
        $line = $source[$lineIndex] ?? '';

        return mb_strlen(mb_rtrim($line));
    }
}
