<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Member\Generator;

use Netcarver\Textile\Website\Phpdoc\Member\IsAllowedAction;
use Netcarver\Textile\Website\Phpdoc\Page\Generator\GenerateClassPageAction;
use Netcarver\Textile\Website\Phpdoc\Page\Generator\GenerateMethodPageAction;
use SimpleXMLElement;

/**
 * Generate pages action.
 */
readonly final class GenerateClassPagesAction
{
    public function __construct(
        private IsAllowedAction $isAllowedAction,
        private GenerateClassPageAction $generateClassPageAction,
        private GenerateMethodPageAction $generateMethodPageAction,
    ) {
    }

    /**
     * @param SimpleXMLElement $document
     * @param SimpleXMLElement $class
     * @param string $outputDirectory
     *
     * @return void
     */
    public function execute(
        SimpleXMLElement $document,
        SimpleXMLElement $class,
        string $outputDirectory
    ): void {
        $canGenerate = false;

        foreach ($class->xpath('method') as $method) {
            if ($this->isAllowedAction->execute($method)) {
                $this->generateMethodPageAction->execute(
                    $document,
                    $class,
                    $method,
                    [
                        'type' => 'method',
                    ],
                    $outputDirectory
                );

                $canGenerate = true;
            }
        }

        foreach ($class->xpath('constant') as $constant) {
            if ($this->isAllowedAction->execute($constant)) {
                $this->generateMethodPageAction->execute(
                    $document,
                    $class,
                    $constant,
                    [
                        'type' => 'constant',
                    ],
                    $outputDirectory
                );

                $canGenerate = true;
            }
        }

        if ($canGenerate) {
            $this->generateClassPageAction->execute(
                $document,
                $class,
                [
                    'type' => 'class',
                ],
                $outputDirectory
            );
        }
    }
}
