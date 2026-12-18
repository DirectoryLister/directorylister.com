<?php

declare(strict_types=1);

namespace App\Clients\GitHub;

use App\Exceptions\GitHubClientException;
use stdClass;

interface GitHubClientInterface
{
    /**
     * Get the latest release for a repository.
     *
     * @throws GitHubClientException
     */
    public function latestRelease(string $owner, string $repository): stdClass;
}
