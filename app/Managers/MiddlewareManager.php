<?php

declare(strict_types=1);

namespace App\Managers;

use DI\Attribute\Inject;
use DI\Container;
use Slim\App;

class MiddlewareManager
{
    /** @var list<callable|string> */
    #[Inject('middlewares')]
    private array $middlewares;

    /** @param App<Container> $app */
    public function __construct(
        private App $app,
    ) {}

    public function __invoke(): void
    {
        foreach ($this->middlewares as $middleware) {
            $this->app->add($middleware);
        }
    }
}
