<?php declare(strict_types=1);

namespace Danilovl\PHPStanRules\NodeVisitor;

use PhpParser\{
    Node,
    NodeFinder,
    NodeVisitorAbstract
};
use PhpParser\Node\Attribute;

/**
 * Marks every node inside attribute arguments (#[OA\Get(...)]): it is a declaration, not code the rules check.
 */
final class AttributeArgumentVisitor extends NodeVisitorAbstract
{
    public const string ATTRIBUTE = 'danilovlInAttribute';

    public function enterNode(Node $node): null
    {
        if (!$node instanceof Attribute) {
            return null;
        }

        $nodeFinder = new NodeFinder;
        $children = $nodeFinder->find($node->args, static fn (Node $child): bool => true);
        foreach ($children as $child) {
            $child->setAttribute(self::ATTRIBUTE, true);
        }

        return null;
    }
}
