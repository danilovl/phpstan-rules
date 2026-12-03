<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\{
    Param,
    Stmt
};
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Node\VirtualNode;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * Tests may describe data provider rows with array shapes, src passes structured data as objects.
 *
 * @implements Rule<Node>
 */
final class NoArrayShapeRule implements Rule
{
    private const string SOURCE_DIRECTORY = '/src/';

    public function getNodeType(): string
    {
        return Node::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        // PHPStan virtual nodes extend Stmt and repeat the doc comment of the real node
        if ($node instanceof VirtualNode || (!$node instanceof Stmt && !$node instanceof Param)) {
            return [];
        }

        $docComment = $node->getDocComment();

        if ($docComment === null || !str_contains($scope->getFile(), self::SOURCE_DIRECTORY)) {
            return [];
        }

        if (!str_contains($docComment->getText(), 'array{')) {
            return [];
        }

        // an overridden method keeps the signature of its parent (FormTypeInterface::buildForm(array $options))
        $isOverride = $node instanceof ClassMethod && $this->isOverride($node, $scope);
        if ($isOverride) {
            return [];
        }

        $error = RuleErrorBuilder::message('Do not describe structured data with array{...} in src: use an object.')
            ->identifier('app.noArrayShape')
            ->line($node->getStartLine())
            ->build();

        return [$error];
    }

    private function isOverride(ClassMethod $method, Scope $scope): bool
    {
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
}
