<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};
use PHPUnit\Framework\TestCase;

/**
 * @implements Rule<ClassMethod>
 */
final class TestMethodNameLengthRule implements Rule
{
    public function __construct(private int $maxLength = 40) {}

    public function getNodeType(): string
    {
        return ClassMethod::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $name = $node->name->toString();
        if (!str_starts_with($name, 'test') || mb_strlen($name) <= $this->maxLength) {
            return [];
        }

        $ancestor = $scope->getClassReflection()?->getAncestorWithClassName(TestCase::class);
        if ($ancestor === null) {
            return [];
        }

        $message = sprintf('Test method name "%s" is longer than %d characters: describe the behaviour in 3-5 words.', $name, $this->maxLength);
        $error = RuleErrorBuilder::message($message)
            ->identifier('app.testMethodName')
            ->line($node->name->getStartLine())
            ->build();

        return [$error];
    }
}
