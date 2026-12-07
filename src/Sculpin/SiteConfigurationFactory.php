<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Sculpin;

use Dflydev\DotAccessConfiguration\ConfigurationInterface;
use Sculpin\Core\SiteConfiguration\SiteConfigurationFactory as SculpinSiteConfigurationFactory;

/**
 * Site configuration factory.
 */
final class SiteConfigurationFactory
{
    /**
     * Gets site configuration.
     *
     * @return ConfigurationInterface
     */
    public function create(): ConfigurationInterface
    {
        $factory = new SculpinSiteConfigurationFactory(
            \dirname(__DIR__, 2),
            \getenv('ENVIRONMENT') ?: 'dev'
        );

        return $factory->create();
    }
}
