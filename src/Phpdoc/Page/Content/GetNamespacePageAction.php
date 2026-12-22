<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Page\Content;

use Netcarver\Textile\Website\Phpdoc\BuildPageHeaderAction;

/**
 * Get namespace page action.
 */
readonly final class GetNamespacePageAction
{
    public function __construct(
        private BuildPageHeaderAction $buildPageHeaderAction,
    ) {
    }

    /**
     * Gets page content for the given full namespace string.
     *
     * @param string $namespace
     *
     * @return void
     */
    public function execute(
        string $namespace
    ): string {
        $components = \explode('\\', '\\' . \trim($namespace, '\\'));
        $name = $components[\count($components) - 1] ?? '';
        $parent = \implode('\\', \array_slice($components, 0, -1));

        $result = [
            $this->buildPageHeaderAction->execute([
                'title' => $name,
                'name' => $name,
                'full_name' => $namespace,
                'parent' => $parent,
                'type' => 'namespace',
                'layout' => 'api/namespace',
            ]),
        ];

        return \implode("\n\n", $result) . "\n";
    }
}
