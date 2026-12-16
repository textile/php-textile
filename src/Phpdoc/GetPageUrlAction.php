<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc;

/**
 * Get page url action.
 */
readonly final class GetPageUrlAction
{
    public function __construct(
        private SanitizeFilePathAction $sanitizeFilePathAction,
    ) {
    }

    /**
     * Builds URL to the specified namespaced page.
     *
     * The `name` should be fully qualified class or method
     * namespace.
     */
    public function execute(
        string $name
    ): ?string {
        if ($name) {
            $name = $this->sanitizeFilePathAction->execute(
                \trim(
                    \str_replace(['\\', '::'], '/', $name),
                    '/'
                )
            );

            if ($name) {
                return \sprintf('docs/api/%s/', $name);
            }
        }

        return null;
    }
}
