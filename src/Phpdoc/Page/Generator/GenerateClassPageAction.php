<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Page\Generator;

use Netcarver\Textile\Website\Phpdoc\GetPagePathAction;
use Netcarver\Textile\Website\Phpdoc\Page\Content\GetClassPageAction;
use SimpleXMLElement;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Generate pages action.
 */
readonly final class GenerateClassPageAction
{
    public function __construct(
        private Filesystem $filesystem,
        private GetPagePathAction $getPagePathAction,
        private GetClassPageAction $getClassPageAction,
    ) {
    }

    /**
     * @param SimpleXMLElement $document
     * @param SimpleXMLElement $class
     * @param array $header
     * @param string $outputDirectory
     *
     * @return void
     */
    public function execute(
        SimpleXMLElement $document,
        SimpleXMLElement $class,
        array $header,
        string $outputDirectory
    ): void {
        $path = $this->getPagePathAction->execute((string) $class->full_name);

        if ($path) {
            $content = $this->getClassPageAction->execute(
                $document,
                $class,
                $header
            );

            $this->filesystem->dumpFile(
                $outputDirectory . '/' . $path,
                $content
            );
        }
    }
}
