<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use AllowDynamicProperties;
use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<InClassNode>
 */
final class ReadonlyClassRule implements Rule
{
    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $class = $node->getOriginalNode();
        if (!$class instanceof Class_ || $class->name === null || $class->extends !== null) {
            return [];
        }

        if ($class->isReadonly() || $class->isAbstract()) {
            return [];
        }

        $nativeReflection = $node->getClassReflection()->getNativeReflection();
        $dynamicPropertiesAttributes = $nativeReflection->getAttributes(AllowDynamicProperties::class);
        if (count($dynamicPropertiesAttributes) > 0) {
            return [];
        }

        $properties = $nativeReflection->getProperties();
        if (count($properties) === 0) {
            return [];
        }

        foreach ($properties as $property) {
            if ($property->isStatic() || !$property->isReadOnly()) {
                return [];
            }
        }

        $className = $class->name->toString();
        $message = sprintf('Class "%s" has only readonly properties: declare it as "readonly class".', $className);
        $error = RuleErrorBuilder::message($message)
            ->identifier('app.readonlyClass')
            ->line($class->name->getStartLine())
            ->build();

        return [$error];
    }
}
