<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc;

/**
 * Get page path action.
 */
readonly final class GetPagePathAction
{
    public function __construct(
        private SanitizeFilePathAction $sanitizeFilePathAction,
    ) {
    }

    /**
     * Gets page path for the given full name.
     *
     * @param string $name
     *
     * @return string|null
     */
    public function execute(string $name): ?string
    {
        if ($name) {
            $name = $this->sanitizeFilePathAction->execute(
                \trim(
                    \str_replace(['\\', '::'], '/', $name),
                    '/'
                )
            );

            if ($name) {
                return \sprintf('%s.textile', $name);
            }
        }

        return null;
    }
}
