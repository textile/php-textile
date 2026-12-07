<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Api\App;

use Symfony\Component\Console\Application;

/**
 * Application factory.
 */
interface ApplicationFactoryInterface
{
    /**
     * Creates new application instance.
     */
    public function create(
        string $name,
        string $version
    ): Application;
}
