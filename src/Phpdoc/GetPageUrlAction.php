<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Phpdoc;

use Netcarver\Textile\Website\Sculpin\SiteConfigurationFactory;

/**
 * Get page url action.
 */
readonly final class GetPageUrlAction
{
    public function __construct(
        private SanitizeFilePathAction $sanitizeFilePathAction,
        private SiteConfigurationFactory $siteConfigurationFactory,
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
        $config = $this->siteConfigurationFactory->create();

        if ($name) {
            $name = $this->sanitizeFilePathAction->execute(
                \trim(
                    \str_replace(['\\', '::'], '/', $name),
                    '/'
                )
            );

            if ($name) {
                return \sprintf('%s/docs/api/%s', $config->get('url'), $name);
            }
        }

        return null;
    }
}
