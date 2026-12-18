<?php

declare(strict_types=1);

use App\Bootstrap\Builder;
use Dotenv\Dotenv;
use Slim\App;

require dirname(__DIR__) . '/vendor/autoload.php';

Dotenv::createUnsafeImmutable(dirname(__DIR__))->safeLoad();

$container = Builder::createContainer(
    dirname(__DIR__) . '/config',
    dirname(__DIR__) . '/cache'
);

$app = $container->get(App::class);

$app->run();
