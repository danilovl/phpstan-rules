<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\{
    Node,
    NodeFinder
};
use PhpParser\Node\Expr\{
    Match_,
    MethodCall,
    Ternary,
    Variable
};
use PhpParser\Node\Identifier;
use PhpParser\Node\Stmt\{
    ClassMethod,
    If_,
    Switch_
};
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};
use PHPUnit\Framework\TestCase;

/**
 * @implements Rule<ClassMethod>
 */
final class ConditionalExpectExceptionRule implements Rule
{
    public function getNodeType(): string
    {
        return ClassMethod::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $statements = $node->getStmts();
        if ($statements === null) {
            return [];
        }

        $ancestor = $scope->getClassReflection()?->getAncestorWithClassName(TestCase::class);
        if ($ancestor === null) {
            return [];
        }

        $nodeFinder = new NodeFinder;
        $conditionals = $nodeFinder->find($statements, $this->isConditional(...));

        $reported = [];
        $errors = [];
        foreach ($conditionals as $conditional) {
            $calls = $nodeFinder->find($conditional, $this->isExpectExceptionCall(...));

            foreach ($calls as $call) {
                $callId = spl_object_id($call);

                if (isset($reported[$callId]) || !$call instanceof MethodCall || !$call->name instanceof Identifier) {
                    continue;
                }

                $reported[$callId] = true;
                $message = sprintf('Do not call "%s()" conditionally: split the success and failure cases into separate tests.', $call->name->toString());
                $errors[] = RuleErrorBuilder::message($message)
                    ->identifier('app.conditionalExpectException')
                    ->line($call->getStartLine())
                    ->build();
            }
        }

        return $errors;
    }

    private function isConditional(Node $node): bool
    {
        return $node instanceof If_ || $node instanceof Ternary || $node instanceof Match_ || $node instanceof Switch_;
    }

    private function isExpectExceptionCall(Node $node): bool
    {
        if (!$node instanceof MethodCall || !$node->var instanceof Variable || !$node->name instanceof Identifier) {
            return false;
        }

        return $node->var->name === 'this' && str_starts_with($node->name->toString(), 'expectException');
    }
}
