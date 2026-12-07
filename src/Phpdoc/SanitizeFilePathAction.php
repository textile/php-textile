<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc;

/**
 * Sanitize filename action.
 */
readonly final class SanitizeFilePathAction
{
    public function __construct(
        private SanitizeFileNameAction $sanitizeFileNameAction
    ) {
    }

    /**
     * Sanitizes and normalizes the given file path.
     *
     * @param string $path
     *
     * @return string
     */
    public function execute(string $path): string
    {
        $components = \preg_split('/[\\\\\/]+/', $path);

        return \implode('/',
            \array_filter(\array_map(
                fn ($component) => $this->sanitizeFileNameAction->execute($component),
                $components
            ))
        );
    }
}
