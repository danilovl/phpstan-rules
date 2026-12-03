<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\Rule;

use PhpParser\Node;
use PhpParser\Node\Stmt\GroupUse;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\{
    Rule,
    RuleErrorBuilder
};

/**
 * A group use is written one name per line, with the opening brace at the end of the first line and "};" on its own line:
 * use App\Model\{
 *     First,
 *     Second
 * };
 *
 * @implements Rule<GroupUse>
 */
final class GroupUseRule implements Rule
{
    private const string MESSAGE = 'Write a group use one name per line, with "{" at the end of the first line and "};" on its own line.';

    /**
     * @param bool $allowSingleLine a group on one line (use App\Model\{First, Second};) is allowed
     */
    public function __construct(private bool $allowSingleLine = false) {}

    public function getNodeType(): string
    {
        return GroupUse::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $startLine = $node->getStartLine();
        $endLine = $node->getEndLine();
        $isSingleLine = $startLine === $endLine;
        if ($isSingleLine && $this->allowSingleLine) {
            return [];
        }

        $isFormatted = !$isSingleLine && $this->isOneNamePerLine($node, $scope->getFile());
        if ($isFormatted) {
            return [];
        }

        $error = RuleErrorBuilder::message(self::MESSAGE)
            ->identifier('app.groupUse')
            ->line($startLine)
            ->build();

        return [$error];
    }

    private function isOneNamePerLine(GroupUse $node, string $file): bool
    {
        static $files = [];

        if (!array_key_exists($file, $files)) {
            $content = @file($file, FILE_IGNORE_NEW_LINES);
            $files[$file] = $content === false ? null : $content;
        }

        $lines = $files[$file];
        if ($lines === null) {
            return true;
        }

        $startLine = $node->getStartLine();
        $endLine = $node->getEndLine();
        $firstLine = mb_rtrim($lines[$startLine - 1] ?? '');
        $lastLine = mb_trim($lines[$endLine - 1] ?? '');
        $isBraceAtEnd = str_ends_with($firstLine, '{');
        $isCloseOnOwnLine = $lastLine === '};';
        // the first line, one line per name and the closing line
        $hasLinePerName = $endLine - $startLine + 1 === count($node->uses) + 2;
        if (!$isBraceAtEnd || !$isCloseOnOwnLine || !$hasLinePerName) {
            return false;
        }

        $expectedLine = $startLine + 1;
        foreach ($node->uses as $use) {
            if ($use->getStartLine() !== $expectedLine) {
                return false;
            }

            $expectedLine++;
        }

        return true;
    }
}
