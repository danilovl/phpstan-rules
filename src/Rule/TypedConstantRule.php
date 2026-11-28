<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\Stmt\ClassConst;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<ClassConst>
 */
final class TypedConstantRule implements Rule
{
    public function getNodeType(): string
    {
        return ClassConst::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        if ($node->type !== null) {
            return [];
        }

        $errors = [];
        foreach ($node->consts as $const) {
            $message = sprintf('Constant "%s" must declare its type: private const int LIMIT = 15;', $const->name->toString());
            $errors[] = RuleErrorBuilder::message($message)
                ->identifier('app.typedConstant')
                ->line($const->getStartLine())
                ->build();
        }

        return $errors;
    }
}
