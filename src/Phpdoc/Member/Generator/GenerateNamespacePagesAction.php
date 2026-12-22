<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Member\Generator;

use Netcarver\Textile\Website\Phpdoc\Page\Generator\GenerateNamespacePageAction;
use SimpleXMLElement;

/**
 * Generate namespace pages action.
 */
readonly final class GenerateNamespacePagesAction
{
    public function __construct(
        private GenerateNamespacePageAction $generateNamespacePageAction,
    ) {
    }

    /**
     * @param SimpleXMLElement $document
     * @param string $outputDirectory
     *
     * @return void
     */
    public function execute(
        SimpleXMLElement $document,
        string $outputDirectory
    ): void {
        $namespaces = [];

        foreach ($document->xpath('file/namespace-alias') as $namespaceAlias) {
            \array_push(
                $namespaces,
                ...$this->getParents((string) $namespaceAlias['name'])
            );
        }

        foreach (\array_unique($namespaces) as $namespace) {
            $this->generateNamespacePageAction->execute(
                $namespace,
                $outputDirectory
            );
        }
    }

    /**
     * @param string $namespace
     *
     * @return string[]
     */
    private function getParents(
        string $namespace
    ): array {
        $parents = [];

        if ($namespace) {
            $components = \explode('\\', trim($namespace, '\\'));

            foreach ($components as $index => $component) {
                $parents[] = $index === 0
                    ? \sprintf('\\%s', \implode('\\', $components))
                    : \sprintf('\\%s', \implode('\\', \array_slice($components, 0, $index * -1)));
            }
        }

        return \array_values(\array_unique(\array_reverse($parents)));
    }
}
