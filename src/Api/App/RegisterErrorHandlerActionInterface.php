<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Api\App;

/**
 * Register error handler action.
 */
interface RegisterErrorHandlerActionInterface
{
    /**
     * Registers error handler that converts errors into exceptions.
     */
    public function execute(): void;
}
