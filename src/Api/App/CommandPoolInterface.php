<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website\Api\App;

use Symfony\Component\Console\Command\Command;

/**
 * Command pool.
 */
interface CommandPoolInterface
{
    /**
     * Gets console commands.
     *
     * @return Command[]
     */
    public function getCommands(): array;
}
