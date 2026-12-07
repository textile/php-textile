<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\App;

use Netcarver\Textile\Website\Api\App\ApplicationFactoryInterface;
use Netcarver\Textile\Website\Api\App\CommandPoolInterface;
use Netcarver\Textile\Website\Api\App\RegisterErrorHandlerActionInterface;
use Symfony\Component\Console\Application;

/**
 * Create application action.
 */
readonly final class CreateApplicationAction
{
    private const NAME = 'PHP-Textile Website CLI';
    private const VERSION = '0.0.0';

    public function __construct(
        private ApplicationFactoryInterface $applicationFactory,
        private RegisterErrorHandlerActionInterface $registerErrorHandlerAction,
        private CommandPoolInterface $commandPool,
    ) {
    }

    /**
     * Initializes CLI application instance.
     */
    public function execute(): Application
    {
        $this->registerErrorHandlerAction->execute();

        $application = $this->applicationFactory->create(
            self::NAME,
            self::VERSION
        );

        foreach ($this->commandPool->getCommands() as $command) {
            $application->add($command);
        }

        return $application;
    }
}
