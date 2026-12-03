<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\{
    FunctionLike,
    Name
};
use PhpParser\Node\Expr\{
    ArrowFunction,
    Yield_,
    YieldFrom
};
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @implements Rule<FunctionLike>
 */
final class GeneratorReturnTypeRule implements Rule
{
    private const string MESSAGE = 'A function with yield declares the return type Generator.';

    public function getNodeType(): string
    {
        return FunctionLike::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $statements = $node->getStmts();
        if ($node instanceof ArrowFunction || $statements === null) {
            return [];
        }

        $returnType = $node->getReturnType();
        $isGenerator = $returnType instanceof Name && $returnType->toLowerString() === 'generator';
        if ($isGenerator) {
            return [];
        }

        $hasYield = $this->containsYield($statements);
        if (!$hasYield) {
            return [];
        }

        // an overridden method keeps the signature of its parent (EasyAdmin configureFields(): iterable)
        $isOverride = $node instanceof ClassMethod && $this->isOverride($node, $scope);
        if ($isOverride) {
            return [];
        }

        // a data provider is reported by app.dataProviderReturnType
        $isDataProvider = $node instanceof ClassMethod && $this->isDataProvider($node, $scope);
        if ($isDataProvider) {
            return [];
        }

        $error = RuleErrorBuilder::message(self::MESSAGE)
            ->identifier('app.generatorReturnType')
            ->line($node->getStartLine())
            ->build();

        return [$error];
    }

    /**
     * @param array<Node> $nodes
     */
    private function containsYield(array $nodes): bool
    {
        foreach ($nodes as $node) {
            if ($node instanceof Yield_ || $node instanceof YieldFrom) {
                return true;
            }

            // yield inside a nested function belongs to that function
            if ($node instanceof FunctionLike) {
                continue;
            }

            foreach ($node->getSubNodeNames() as $name) {
                $subNode = $node->{$name};
                $children = is_array($subNode) ? $subNode : [$subNode];
                $nodeChildren = array_filter($children, static fn (mixed $child): bool => $child instanceof Node);
                $hasYield = $this->containsYield($nodeChildren);
                if ($hasYield) {
                    return true;
                }
            }
        }

        return false;
    }

    private function isOverride(ClassMethod $method, Scope $scope): bool
    {
        foreach ($method->attrGroups as $attrGroup) {
            foreach ($attrGroup->attrs as $attribute) {
                if ($attribute->name->getLast() === 'Override') {
                    return true;
                }
            }
        }

        $classReflection = $scope->getClassReflection();
        if ($classReflection === null) {
            return false;
        }

        $name = $method->name->toString();
        foreach ($classReflection->getAncestors() as $ancestor) {
            $isParentMethod = $ancestor->getName() !== $classReflection->getName() && $ancestor->hasNativeMethod($name);
            if ($isParentMethod) {
                return true;
            }
        }

        return false;
    }

    private function isDataProvider(ClassMethod $method, Scope $scope): bool
    {
        $classReflection = $scope->getClassReflection();
        if ($classReflection === null) {
            return false;
        }

        $name = $method->name->toLowerString();
        foreach ($classReflection->getNativeReflection()->getMethods() as $classMethod) {
            foreach ($classMethod->getAttributes(DataProvider::class) as $attribute) {
                $arguments = $attribute->getArguments();
                $provider = $arguments[0] ?? $arguments['methodName'] ?? null;
                if (is_string($provider) && mb_strtolower($provider) === $name) {
                    return true;
                }
            }
        }

        return false;
    }
}
