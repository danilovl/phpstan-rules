<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Expr\ArrowFunction;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<FunctionLike>
 */
final class MultilineParametersRule implements Rule
{
    private const int PARAMETER_LIMIT = 3;

    private const int LINE_LENGTH_LIMIT = 120;

    public function getNodeType(): string
    {
        return FunctionLike::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $parameters = $node->getParams();

        if ($node instanceof ArrowFunction || $parameters === []) {
            return [];
        }

        $startLine = $node->getStartLine();
        $lines = [$startLine => true];
        $isPerRow = true;
        foreach ($parameters as $parameter) {
            $parameterLine = $parameter->var->getStartLine();

            if (isset($lines[$parameterLine])) {
                $isPerRow = false;
            }

            $lines[$parameterLine] = true;
        }

        if ($isPerRow) {
            return [];
        }

        $isTooMany = count($parameters) >= self::PARAMETER_LIMIT;
        $isTooLong = $this->signatureLength($node, $scope) > self::LINE_LENGTH_LIMIT;

        if (!$isTooMany && !$isTooLong) {
            return [];
        }

        $error = RuleErrorBuilder::message('Write the parameters of a function with three or more parameters or a long signature one per line.')
            ->identifier('app.multilineParameters')
            ->line($startLine)
            ->build();

        return [$error];
    }

    private function signatureLength(FunctionLike $node, Scope $scope): int
    {
        $file = $scope->getFile();
        if (!is_file($file)) {
            return 0;
        }

        $source = file($file);
        if ($source === false) {
            return 0;
        }

        $lineIndex = $node->getStartLine() - 1;
        $line = $source[$lineIndex] ?? '';

        return mb_strlen(mb_rtrim($line));
    }
}
