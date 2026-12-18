<?php

declare(strict_types=1);

namespace App\Clients\GitHub;

use App\Exceptions\GitHubClientException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use stdClass;

class LiveGitHubClient implements GitHubClientInterface
{
    public function __construct(
        private Client $client
    ) {}

    /** @throws GitHubClientException */
    public function latestRelease(string $owner, string $repository): stdClass
    {
        try {
            $response = $this->client->get(sprintf('repos/%s/%s/releases/latest', $owner, $repository));
        } catch (GuzzleException $exception) {
            throw new GitHubClientException('Failed to fetch the latest release', previous: $exception);
        }

        return (object) json_decode((string) $response->getBody(), flags: JSON_THROW_ON_ERROR);
    }
}
