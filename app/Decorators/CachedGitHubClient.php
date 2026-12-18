<?php

declare(strict_types=1);

namespace App\Decorators;

use App\Clients\GitHub\GitHubClientInterface;
use App\Exceptions\GitHubClientException;
use DateInterval;
use stdClass;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class CachedGitHubClient implements GitHubClientInterface
{
    public function __construct(
        private GitHubClientInterface $github,
        private CacheInterface $cache,
    ) {}

    public function latestRelease(string $owner, string $repository): stdClass
    {
        return $this->cache->get(
            sprintf('github-latest-release-%s-%s', $owner, $repository),
            function (ItemInterface $item) use ($owner, $repository): stdClass {
                try {
                    $release = $this->github->latestRelease($owner, $repository);
                } catch (GitHubClientException) {
                    $item->expiresAfter(DateInterval::createFromDateString('1 minute'));

                    return (object) [];
                }

                $item->expiresAfter(DateInterval::createFromDateString('1 hour'));

                return $release;
            }
        );
    }
}
