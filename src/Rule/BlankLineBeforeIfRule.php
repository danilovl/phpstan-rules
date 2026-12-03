<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\{
    Node,
    NodeFinder
};
use PhpParser\Node\Expr\{
    Assign,
    Variable
};
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\{
    Expression,
    If_
};
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    IdentifierRuleError,
    Rule,
    RuleErrorBuilder
};

/**
 * @implements Rule<Node>
 */
final readonly class BlankLineBeforeIfRule implements Rule
{
    private const string THIS_VARIABLE = 'this';

    private const string MESSAGE = 'Add an empty line before if, unless its condition uses the variable assigned on the line above.';

    private const string STRICT_MESSAGE = 'Add an empty line before if, unless its condition uses only the variable assigned on the line above.';

    public function __construct(private bool $strict = false) {}

    public function getNodeType(): string
    {
        return Node::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $statements = $this->statements($node);
        if ($statements === []) {
            return [];
        }

        $errors = [];
        $previous = null;
        foreach ($statements as $statement) {
            if ($statement instanceof If_ && $previous !== null) {
                $error = $this->check($previous, $statement);
                if ($error !== null) {
                    $errors[] = $error;
                }
            }

            $previous = $statement;
        }

        return $errors;
    }

    /**
     * @return list<Stmt>
     */
    private function statements(Node $node): array
    {
        $hasStatements = in_array('stmts', $node->getSubNodeNames(), true);
        if (!$hasStatements) {
            return [];
        }

        $statements = $node->stmts ?? [];
        if (!is_array($statements)) {
            return [];
        }

        $result = [];
        foreach ($statements as $statement) {
            if ($statement instanceof Stmt) {
                $result[] = $statement;
            }
        }

        return $result;
    }

    private function check(Stmt $previous, If_ $if): ?IdentifierRuleError
    {
        $ifStartLine = $this->startLine($if);
        $hasBlankLine = $ifStartLine - $previous->getEndLine() > 1;
        if ($hasBlankLine) {
            return null;
        }

        $assignedVariable = $this->assignedVariable($previous);
        $conditionVariables = $this->conditionVariables($if);
        $usesVariable = $assignedVariable !== null && in_array($assignedVariable, $conditionVariables, true);
        $isOnlyVariable = $assignedVariable !== null && $conditionVariables === [$assignedVariable];
        $isAllowed = $this->strict ? $isOnlyVariable : $usesVariable;
        if ($isAllowed) {
            return null;
        }

        $message = $this->strict ? self::STRICT_MESSAGE : self::MESSAGE;

        return RuleErrorBuilder::message($message)
            ->identifier('app.blankLineBeforeIf')
            ->line($if->getStartLine())
            ->build();
    }

    private function startLine(If_ $if): int
    {
        $startLine = $if->getStartLine();
        foreach ($if->getComments() as $comment) {
            $startLine = min($startLine, $comment->getStartLine());
        }

        return $startLine;
    }

    private function assignedVariable(Stmt $statement): ?string
    {
        if (!$statement instanceof Expression || !$statement->expr instanceof Assign) {
            return null;
        }

        $variable = $statement->expr->var;

        return $variable instanceof Variable && is_string($variable->name) ? $variable->name : null;
    }

    /**
     * @return list<string>
     */
    private function conditionVariables(If_ $if): array
    {
        $nodeFinder = new NodeFinder;
        $variables = $nodeFinder->findInstanceOf($if->cond, Variable::class);
        $names = [];
        foreach ($variables as $variable) {
            $name = $variable->name;
            if (is_string($name) && $name !== self::THIS_VARIABLE) {
                $names[$name] = true;
            }
        }

        return array_keys($names);
    }
}
