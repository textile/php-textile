<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\App;

use Netcarver\Textile\Website\Api\App\ApplicationFactoryInterface;
use Symfony\Component\Console\Application;

/**
 * Application factory.
 */
final class ApplicationFactory implements ApplicationFactoryInterface
{
    /**
     * Create new application instance.
     */
    public function create(
        string $name,
        string $version,
    ): Application {
        return new Application(
            $name,
            $version
        );
    }
}
