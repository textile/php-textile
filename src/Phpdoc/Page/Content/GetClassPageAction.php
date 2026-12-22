<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc\Page\Content;

use Netcarver\Textile\Website\Phpdoc\BuildPageHeaderAction;
use Netcarver\Textile\Website\Phpdoc\FormatDescriptionAction;
use Netcarver\Textile\Website\Phpdoc\Member\GetLinksAction;
use SimpleXMLElement;

/**
 * Get class page action.
 */
readonly final class GetClassPageAction
{
    public function __construct(
        private FormatDescriptionAction $formatDescriptionAction,
        private BuildPageHeaderAction $buildPageHeaderAction,
        private GetLinksAction $getLinksAction,
    ) {
    }

    /**
     * @param SimpleXMLElement $document
     * @param SimpleXMLElement $class
     * @param array $header
     *
     * @return string
     */
    public function execute(
        SimpleXMLElement $document,
        SimpleXMLElement $class,
        array $header,
    ): string {
        $longDescription = $this->formatDescriptionAction->execute(
            $document,
            (string) $class->docblock->{'long-description'}
        );

        $result = [
            $this->buildPageHeaderAction->execute([
                'title' => (string) $class->name,
                'name' => (string) $class->name,
                'full_name' => (string) $class->full_name,
                'parent' => (string) $class['namespace'],
                'description' => (string) $class->docblock->description,
                ...$header,
                ...$this->getLinksAction->execute($class),
            ]),
        ];

        if ($longDescription) {
            $result[] = $longDescription;
        }

        return \implode("\n\n", $result) . "\n";
    }
}
