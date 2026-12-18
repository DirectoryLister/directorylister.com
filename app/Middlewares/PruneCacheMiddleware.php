<?php

declare(strict_types=1);

namespace App\Middlewares;

use DI\Attribute\Inject;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Random\RandomException;
use Symfony\Component\Cache\PruneableInterface;
use Symfony\Contracts\Cache\CacheInterface;

class PruneCacheMiddleware
{
    #[Inject(CacheInterface::class)]
    private CacheInterface $cache;

    #[Inject('cache_lottery')]
    private int $cacheLottery;

    /** @throws RandomException */
    public function __invoke(Request $request, RequestHandler $handler): ResponseInterface
    {
        $response = $handler->handle($request);

        if (! $this->cache instanceof PruneableInterface) {
            return $response;
        }

        if ($this->winsLottery()) {
            $this->cache->prune();
        }

        return $response;
    }

    /**
     * Determine if this request wins the lottery.
     *
     * @throws RandomException
     */
    private function winsLottery(): bool
    {
        return random_int(1, 100) <= $this->cacheLottery;
    }
}
