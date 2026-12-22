<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Page\Generator;

use Netcarver\Textile\Website\Phpdoc\GetPagePathAction;
use Netcarver\Textile\Website\Phpdoc\Page\Content\GetNamespacePageAction;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Generate pages action.
 */
readonly final class GenerateNamespacePageAction
{
    public function __construct(
        private Filesystem $filesystem,
        private GetPagePathAction $getPagePathAction,
        private GetNamespacePageAction $getNamespacePageAction,
    ) {
    }

    /**
     * @param string $namespace
     * @param string $outputDirectory
     *
     * @return void
     */
    public function execute(
        string $namespace,
        string $outputDirectory
    ): void {
        $path = $this->getPagePathAction->execute($namespace);

        if ($path) {
            $content = $this->getNamespacePageAction->execute($namespace);

            $this->filesystem->dumpFile(
                $outputDirectory . '/' . $path,
                $content
            );
        }
    }
}
