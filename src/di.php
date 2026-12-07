<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website;

use Netcarver\Textile\Website\Api\App\ApplicationFactoryInterface;
use Netcarver\Textile\Website\Api\App\CommandPoolInterface;
use Netcarver\Textile\Website\Api\App\RegisterErrorHandlerActionInterface;
use Netcarver\Textile\Website\App\ApplicationFactory;
use Netcarver\Textile\Website\App\CommandPool;
use Netcarver\Textile\Website\App\RegisterErrorHandlerAction;
use function DI\get;

return [
    ApplicationFactoryInterface::class => get(ApplicationFactory::class),
    CommandPoolInterface::class => get(CommandPool::class),
    RegisterErrorHandlerActionInterface::class => get(RegisterErrorHandlerAction::class),
];
