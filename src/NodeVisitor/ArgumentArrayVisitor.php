<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\NodeVisitor;

use Danilovl\PHPStanRules\Helper\ArgumentHelper;
use PhpParser\{
    Node,
    NodeVisitorAbstract
};
use PhpParser\Node\Expr\{
    Array_,
    CallLike
};

/**
 * Marks an array passed directly as an argument of a call ($this->assertSame([...], $actual)), PHPStan nodes have no parent.
 */
final class ArgumentArrayVisitor extends NodeVisitorAbstract
{
    public const string ATTRIBUTE = 'danilovlArgumentArray';

    public const string NAMED_OWN_LINE_ATTRIBUTE = 'danilovlNamedOwnLineArgumentArray';

    public function enterNode(Node $node): null
    {
        if (!$node instanceof CallLike || $node->isFirstClassCallable()) {
            return null;
        }

        foreach ($node->getArgs() as $arg) {
            if (!$arg->value instanceof Array_) {
                continue;
            }

            $arg->value->setAttribute(self::ATTRIBUTE, true);
            $isNamedOnOwnLine = $arg->name !== null && ArgumentHelper::isOnOwnLine($node, $arg);
            if ($isNamedOnOwnLine) {
                $arg->value->setAttribute(self::NAMED_OWN_LINE_ATTRIBUTE, true);
            }
        }

        return null;
    }
}
