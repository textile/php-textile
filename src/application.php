<?php

declare(strict_types=1);

namespace Netcarver\Textile\Website;

use DI\ContainerBuilder;
use Netcarver\Textile\Website\App\CreateApplicationAction;

error_reporting(E_ERROR | E_WARNING | E_PARSE);

require dirname(__DIR__) . '/vendor/autoload.php';

$builder = new ContainerBuilder();
$builder->addDefinitions(__DIR__ . '/di.php');
$container = $builder->build();

$container->get(CreateApplicationAction::class)
    ->execute()
    ->run();
