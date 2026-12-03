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
    /**
     * @param string $namespace a class with this namespace segment is a helper
     * @param string $sourceDirectory only files whose path contains this string are checked (tests mirror src)
     */
    public function __construct(
        private string $namespace = 'Helper',
        private string $sourceDirectory = '/src/'
    ) {}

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

        if (!in_array($this->namespace, $segments, true) || $classReflection->isAnonymous()) {
            return [];
        }

        // tests mirror src, so their Helper namespaces contain test cases and mocks
        if (!str_contains($scope->getFile(), $this->sourceDirectory)) {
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
