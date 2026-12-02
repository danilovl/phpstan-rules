<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\{
    ClassLike,
    ClassMethod
};
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @implements Rule<InClassNode>
 */
final class DataProviderReturnTypeRule implements Rule
{
    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $ancestor = $node->getClassReflection()->getAncestorWithClassName(TestCase::class);
        if ($ancestor === null) {
            return [];
        }

        $class = $node->getOriginalNode();
        $providerNames = $this->providerNames($class);

        $errors = [];
        foreach ($class->getMethods() as $method) {
            $name = $method->name->toLowerString();

            if (!in_array($name, $providerNames, true)) {
                continue;
            }

            $returnsGenerator = $this->returnsGenerator($method);

            if ($method->isStatic() && $returnsGenerator) {
                continue;
            }

            $message = sprintf('Data provider "%s" must be a static method returning Generator.', $method->name->toString());
            $errors[] = RuleErrorBuilder::message($message)
                ->identifier('app.dataProviderReturnType')
                ->line($method->name->getStartLine())
                ->build();
        }

        return $errors;
    }

    /**
     * @return list<string>
     */
    private function providerNames(ClassLike $class): array
    {
        $names = [];

        foreach ($class->getMethods() as $method) {
            foreach ($method->attrGroups as $attrGroup) {
                foreach ($attrGroup->attrs as $attribute) {
                    $attributeName = $attribute->name->toString();
                    $firstArgument = $attribute->args[0] ?? null;

                    if ($attributeName !== DataProvider::class || $firstArgument === null) {
                        continue;
                    }

                    if ($firstArgument->value instanceof String_) {
                        $names[] = mb_strtolower($firstArgument->value->value);
                    }
                }
            }
        }

        return $names;
    }

    private function returnsGenerator(ClassMethod $method): bool
    {
        $returnType = $method->returnType;

        return $returnType instanceof Name && $returnType->toLowerString() === 'generator';
    }
}
