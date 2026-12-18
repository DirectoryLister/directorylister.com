<?php

declare(strict_types=1);

namespace Tests\Decorators;

use App\Clients\GitHub\GitHubClientInterface;
use App\Decorators\CachedGitHubClient;
use App\Exceptions\GitHubClientException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use stdClass;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Tests\TestCase;

#[CoversClass(CachedGitHubClient::class)]
class CachedGitHubClientTest extends TestCase
{
    /** @throws GitHubClientException */
    #[Test]
    public function it_caches_a_successful_release_response(): void
    {
        $release = (object) ['tag_name' => '1.0.0'];

        $github = $this->createMock(GitHubClientInterface::class);
        $github->expects($this->once())->method('latestRelease')
            ->with('DirectoryLister', 'DirectoryLister')
            ->willReturn($release);

        $cached = new CachedGitHubClient($github, new ArrayAdapter);

        $first = $cached->latestRelease('DirectoryLister', 'DirectoryLister');
        $second = $cached->latestRelease('DirectoryLister', 'DirectoryLister');

        $this->assertSame('1.0.0', $first->tag_name);
        $this->assertSame('1.0.0', $second->tag_name);
    }

    /** @throws GitHubClientException */
    #[Test]
    public function it_caches_an_empty_object_when_the_request_fails(): void
    {
        $github = $this->createMock(GitHubClientInterface::class);
        $github->expects($this->once())->method('latestRelease')
            ->with('DirectoryLister', 'DirectoryLister')
            ->willThrowException(new GitHubClientException('Request failed'));

        $cached = new CachedGitHubClient($github, new ArrayAdapter);

        $first = $cached->latestRelease('DirectoryLister', 'DirectoryLister');
        $second = $cached->latestRelease('DirectoryLister', 'DirectoryLister');

        $this->assertInstanceOf(stdClass::class, $first);
        $this->assertInstanceOf(stdClass::class, $second);
        $this->assertSame([], get_object_vars($first));
        $this->assertSame([], get_object_vars($second));
    }
}
