<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\App;

use Netcarver\Textile\Website\Api\App\RegisterErrorHandlerActionInterface;

/**
 * Register error handler action.
 *
 * @codeCoverageIgnore
 */
final class RegisterErrorHandlerAction implements RegisterErrorHandlerActionInterface
{
    /**
     * {@inheritdoc}
     */
    public function execute(): void
    {
        \set_error_handler(static function (int $severity, string $message, string $filename, int $line) {
            throw new \ErrorException(
                $message,
                0,
                $severity,
                $filename,
                $line
            );
        });
    }
}
