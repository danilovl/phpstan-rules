<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\Stmt\{
    GroupUse,
    Namespace_,
    Use_
};
use PHPStan\Analyser\Scope;
use PHPStan\Node\FileNode;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * Names imported from the same namespace are written in one group use:
 * use App\Model\First; use App\Model\Second; -> use App\Model\{ First, Second };
 * Only the direct namespace counts: use App\Model; and use App\Model\First; are not grouped.
 *
 * @implements Rule<FileNode>
 */
final class UseGroupingRule implements Rule
{
    public function getNodeType(): string
    {
        return FileNode::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $errors = [];
        $blocks = [$node->getNodes()];
        foreach ($node->getNodes() as $statement) {
            if ($statement instanceof Namespace_) {
                $blocks[] = $statement->stmts;
            }
        }

        foreach ($blocks as $statements) {
            foreach ($this->splitNamespaces($statements) as $namespace => $lines) {
                $message = sprintf('Group the names imported from %s in one use.', $namespace);
                $error = RuleErrorBuilder::message($message)
                    ->identifier('app.useGrouping')
                    ->line($lines[1])
                    ->build();

                $errors[] = $error;
            }
        }

        return $errors;
    }

    /**
     * Namespaces whose names are imported by several use statements, with the lines of those statements.
     *
     * @param array<Node> $statements
     * @return array<string, non-empty-list<int>>
     */
    private function splitNamespaces(array $statements): array
    {
        $lines = [];
        foreach ($statements as $statement) {
            if ($statement instanceof GroupUse) {
                // a group of classes has no type of its own (TYPE_UNKNOWN), like use App\Model\First;
                $type = $statement->type !== Use_::TYPE_UNKNOWN ? $statement->type : Use_::TYPE_NORMAL;
                $key = $type . '|' . $statement->prefix->toString();
                $lines[$key][] = $statement->getStartLine();

                continue;
            }

            if (!$statement instanceof Use_) {
                continue;
            }

            foreach ($statement->uses as $use) {
                $parts = $use->name->getParts();
                // a global name (use DateTimeImmutable;) has no namespace to group by
                if (count($parts) < 2) {
                    continue;
                }

                array_pop($parts);
                $type = $use->type !== Use_::TYPE_UNKNOWN ? $use->type : $statement->type;
                $key = $type . '|' . implode('\\', $parts);
                $lines[$key][] = $statement->getStartLine();
            }
        }

        $split = [];
        foreach ($lines as $key => $statementLines) {
            $uniqueLines = array_unique($statementLines);
            $statementLines = array_values($uniqueLines);
            if (count($statementLines) < 2) {
                continue;
            }

            $namespace = explode('|', $key, 2)[1];
            $split[$namespace] = $statementLines;
        }

        return $split;
    }
}
