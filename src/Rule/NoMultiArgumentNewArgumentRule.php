<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use Danilovl\PHPStanRules\Helper\ArgumentHelper;
use Danilovl\PHPStanRules\NodeVisitor\{
    AttributeArgumentVisitor,
    ConditionalExpressionVisitor
};
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\{
    CallLike,
    New_
};
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<CallLike>
 */
final class NoMultiArgumentNewArgumentRule implements Rule
{
    /**
     * @param bool $allowNamedOnOwnLine position: new Position(lat: $lat, lng: $lng) on its own line of a multi-line call is allowed
     */
    public function __construct(private bool $allowNamedOnOwnLine = true) {}

    public function getNodeType(): string
    {
        return CallLike::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $isInAttribute = $node->getAttribute(AttributeArgumentVisitor::ATTRIBUTE) === true;
        if ($isInAttribute) {
            return [];
        }

        if ($node->isFirstClassCallable()) {
            return [];
        }

        $errors = [];
        foreach ($node->getArgs() as $arg) {
            $value = $arg->value;
            $isConditional = $value->getAttribute(ConditionalExpressionVisitor::ATTRIBUTE) === true;
            if ($isConditional) {
                continue;
            }

            if (!$value instanceof New_ || count($value->args) < 2) {
                continue;
            }

            $isAllowed = $this->allowNamedOnOwnLine && $this->isSimpleNamedArgument($node, $arg, $value);
            if ($isAllowed) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message('Assign an object created with several arguments to a variable before passing it as an argument.')
                ->identifier('app.newArgument')
                ->line($value->getStartLine())
                ->build();
        }

        return $errors;
    }

    /**
     * position: new Position(lat: $lat, lng: $lng) on its own line of a multi-line call with named arguments.
     */
    private function isSimpleNamedArgument(CallLike $call, Arg $arg, New_ $value): bool
    {
        $isOnOwnLine = ArgumentHelper::isOnOwnLine($call, $arg);
        if ($arg->name === null || !$isOnOwnLine) {
            return false;
        }

        foreach ($value->getArgs() as $innerArg) {
            $isSimple = ArgumentHelper::isSimpleValue($innerArg->value);
            if (!$isSimple) {
                return false;
            }
        }

        return true;
    }
}
