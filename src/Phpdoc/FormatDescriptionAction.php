<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc;

/**
 * Format description action.
 */
final class FormatDescriptionAction
{
    /**
     * Formats long description.
     *
     * @param string $description
     *
     * @return string
     */
    public function execute(string $description): string
    {
        if ($description) {
            $paragraphs = explode("\n\n", $description);

            foreach ($paragraphs as &$paragraph) {
                if (str_starts_with($paragraph, 'bc. ')) {
                    $paragraph = 'bc(language-php). ' . \trim(\substr($paragraph, 3));
                    continue;
                }

                if (strpos($paragraph, '<code>') === 0) {
                    $paragraph = 'bc(language-php). ' . trim(substr($paragraph, 6, -7));
                }
            }

            return implode("\n\n", $paragraphs);
        }

        return '';
    }
}
