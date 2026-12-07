<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\App;

use Netcarver\Textile\Website\Api\App\CommandPoolInterface;
use Netcarver\Textile\Website\Command\Phpdoc\GenerateCommand;

/**
 * Command pool.
 *
 * @codeCoverageIgnore
 */
readonly final class CommandPool implements CommandPoolInterface
{
    public function __construct(
        private GenerateCommand $generateCommand,
    ) {
    }

    /**
     * {@inheritDoc}
     */
    public function getCommands(): array
    {
        return [
            $this->generateCommand,
        ];
    }
}
