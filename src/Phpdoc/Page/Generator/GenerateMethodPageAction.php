<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Page\Generator;

use Netcarver\Textile\Website\Phpdoc\GetPagePathAction;
use Netcarver\Textile\Website\Phpdoc\Member\IsAllowedAction;
use Netcarver\Textile\Website\Phpdoc\Page\Content\GetMethodPageAction;
use SimpleXMLElement;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Generate pages action.
 */
readonly final class GenerateMethodPageAction
{
    public function __construct(
        private Filesystem $filesystem,
        private GetPagePathAction $getPagePathAction,
        private GetMethodPageAction $getMethodPageAction,
        private IsAllowedAction $isAllowedAction
    ) {
    }

    /**
     * @param SimpleXMLElement $document
     * @param SimpleXMLElement $class
     * @param SimpleXMLElement $method
     * @param array $header
     * @param string $outputDirectory
     *
     * @return void
     */
    public function execute(
        SimpleXMLElement $document,
        SimpleXMLElement $class,
        SimpleXMLElement $method,
        array $header,
        string $outputDirectory
    ): void {
        if (!$this->isAllowedAction->execute($method)) {
            return;
        }

        $path = $this->getPagePathAction->execute((string) $method->full_name);

        if ($path) {
            $content = $this->getMethodPageAction->execute($document, $class, $method, $header);

            $this->filesystem->dumpFile(
                $outputDirectory . '/' . $path,
                $content
            );
        }
    }
}
