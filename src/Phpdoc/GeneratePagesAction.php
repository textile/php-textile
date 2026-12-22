<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc;

use InvalidArgumentException;
use Netcarver\Textile\Website\Phpdoc\Member\Generator\GenerateClassPagesAction;
use Netcarver\Textile\Website\Phpdoc\Member\Generator\GenerateNamespacePagesAction;
use SimpleXMLElement;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Generate pages action.
 */
readonly final class GeneratePagesAction
{
    public function __construct(
        private Filesystem $filesystem,
        private GenerateClassPagesAction $generateClassPagesAction,
        private GenerateNamespacePagesAction $generateNamespacePagesAction,
    ) {
    }

    /**
     * Generates API documentation pages from PHPDoc structure file.
     */
    public function execute(
        string $filename,
        string $outputDirectory
    ): void {
        if (!$outputDirectory) {
            throw new InvalidArgumentException('Output directory cannot be empty.');
        }

        $document = new SimpleXMLElement($filename, 0, true);

        $this->prepareDirectory($outputDirectory);

        // Generate documentation for classes, interfaces and enums.
        foreach ($document->xpath('file/class|file/interface|file/enum') as $class) {
            $this->generateClassPagesAction->execute(
                $document,
                $class,
                $outputDirectory
            );
        }

        $this->generateNamespacePagesAction->execute($document, $outputDirectory);
    }

    /**
     * Creates a new empty output directory.
     *
     * @param string $outputDirectory
     *
     * @return void
     */
    private function prepareDirectory(string $outputDirectory): void
    {
        $root = dirname(__DIR__, 2);

        if (!str_starts_with($outputDirectory, $root)) {
            throw new InvalidArgumentException(
                \sprintf(
                    'Output directory needs to be within %s',
                    $root
                )
            );
        }

        $this->filesystem->remove($outputDirectory);
        $this->filesystem->mkdir($outputDirectory);
    }
}
