<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\Param;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<ClassMethod>
 */
final class SingleParameterConstructorRule implements Rule
{
    private const string ONE_LINE_MESSAGE = 'Declare a constructor with a single parameter on one line.';

    private const string ATTRIBUTE_MESSAGE = 'Declare a constructor whose single parameter has an attribute on several lines: the attribute and the parameter each on its own line.';

    public function getNodeType(): string
    {
        return ClassMethod::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if ($node->name->toLowerString() !== '__construct' || count($node->params) !== 1) {
            return [];
        }

        $line = $node->name->getStartLine();
        $parameter = $node->params[0];
        $hasAttribute = $parameter->attrGroups !== [];
        $isValid = $hasAttribute ? $this->isAttributeLayout($parameter, $line) : $this->isOneLine($parameter, $line);
        if ($isValid) {
            return [];
        }

        $message = $hasAttribute ? self::ATTRIBUTE_MESSAGE : self::ONE_LINE_MESSAGE;
        $error = RuleErrorBuilder::message($message)
            ->identifier('app.singleParameterConstructor')
            ->line($line)
            ->build();

        return [$error];
    }

    private function isOneLine(Param $parameter, int $line): bool
    {
        return $parameter->getStartLine() === $line && $parameter->getEndLine() === $line;
    }

    private function isAttributeLayout(Param $parameter, int $line): bool
    {
        $firstAttributeLine = PHP_INT_MAX;
        $lastAttributeLine = 0;
        foreach ($parameter->attrGroups as $attributeGroup) {
            $firstAttributeLine = min($firstAttributeLine, $attributeGroup->getStartLine());
            $lastAttributeLine = max($lastAttributeLine, $attributeGroup->getEndLine());
        }

        $variableLine = $parameter->var->getStartLine();

        return $firstAttributeLine > $line && $variableLine > $lastAttributeLine;
    }
}
