<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<ClassMethod>
 */
final class HelperStaticMethodRule implements Rule
{
    private const string HELPER_NAMESPACE = 'Helper';

    private const string SOURCE_DIRECTORY = '/src/';

    public function getNodeType(): string
    {
        return ClassMethod::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $classReflection = $scope->getClassReflection();
        $namespace = $scope->getNamespace();

        if ($node->isStatic() || $classReflection === null || $namespace === null || !$classReflection->isClass()) {
            return [];
        }

        $segments = explode('\\', $namespace);

        if (!in_array(self::HELPER_NAMESPACE, $segments, true) || $classReflection->isAnonymous()) {
            return [];
        }

        // tests mirror src, so their Helper namespaces contain test cases and mocks
        if (!str_contains($scope->getFile(), self::SOURCE_DIRECTORY)) {
            return [];
        }

        $message = sprintf(
            'Method "%s" of helper class "%s" must be static: a helper has no state and no dependencies, otherwise move it to a service.',
            $node->name->toString(),
            $classReflection->getName()
        );
        $error = RuleErrorBuilder::message($message)
            ->identifier('app.helperStaticMethod')
            ->line($node->name->getStartLine())
            ->build();

        return [$error];
    }
}
