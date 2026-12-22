<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc;

use SimpleXMLElement;

/**
 * Format description action.
 */
readonly final class FormatDescriptionAction
{
    public function __construct(
        private GetPageUrlAction $getPageUrlAction,
    ) {
    }

    /**
     * Formats description.
     *
     * @param SimpleXMLElement $document
     * @param string $description
     *
     * @return string
     */
    public function execute(
        SimpleXMLElement $document,
        string $description
    ): string {
        if ($description) {
            $replacements = $this->getReplacementTokens($document);

            $description = $this->processBlocks(
                $description,
                $replacements
            );
        }

        return $description;
    }

    /**
     * @param string $description
     * @param array<string, string> $replacements
     *
     * @return string
     */
    private function processBlocks(
        string $description,
        array $replacements
    ): string {
        $paragraphs = \explode("\n\n", $description);

        foreach ($paragraphs as &$paragraph) {
            if (\str_starts_with($paragraph, 'bc. <')) {
                $paragraph = 'bc(language-html). ' . \trim(\substr($paragraph, 3));
                continue;
            }

            if (\str_starts_with($paragraph, 'bc.. <')) {
                $paragraph = 'bc(language-html).. ' . \trim(\substr($paragraph, 4));
                continue;
            }

            if (\str_starts_with($paragraph, 'bc. ')) {
                $paragraph = 'bc(language-php). ' . \trim(\substr($paragraph, 3));
                continue;
            }

            if (\str_starts_with($paragraph, 'bc.. ')) {
                $paragraph = 'bc(language-php).. ' . \trim(\substr($paragraph, 4));
                continue;
            }

            $paragraph = \strtr($paragraph, $replacements);
        }

        return \implode("\n\n", $paragraphs);
    }

    /**
     * @param SimpleXMLElement $document
     *
     * @return array<string, string>
     */
    private function getReplacementTokens(
        SimpleXMLElement $document
    ): array {
        $replacements = [];

        foreach ($document->xpath('file/class|file/interface|file/class/method|file/class/constant') as $node) {
            $fullName = (string) $node->full_name;
            $parts = \explode('\\', $fullName);
            $basename = \end($parts);
            $url = $this->getPageUrlAction->execute($fullName);
            $text = \sprintf('["%s":%s]', $basename, $url);
            $replacements[\sprintf('{@see %s}', $fullName)] = $text;
            $replacements[\sprintf('{@see %s}', $basename)] = $text;
        }

        return $replacements;
    }
}
