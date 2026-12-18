<?php

declare(strict_types=1);

namespace Tests\Clients\GitHub;

use App\Clients\GitHub\LiveGitHubClient;
use App\Exceptions\GitHubClientException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(LiveGitHubClient::class)]
class LiveGitHubClientTest extends TestCase
{
    /** @throws GitHubClientException */
    #[Test]
    public function it_returns_the_latest_release(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['tag_name' => '1.0.0'], flags: JSON_THROW_ON_ERROR)),
        ]);

        $client = new Client([
            'base_uri' => 'https://api.github.com/',
            'handler' => HandlerStack::create($mock),
        ]);

        $release = (new LiveGitHubClient($client))->latestRelease('DirectoryLister', 'DirectoryLister');

        $this->assertSame('1.0.0', $release->tag_name);
    }

    /** @throws GitHubClientException */
    #[Test]
    public function it_throws_an_exception_when_the_request_fails(): void
    {
        $mock = new MockHandler([
            new ConnectException('Connection failed', new Request('GET', 'repos/DirectoryLister/DirectoryLister/releases/latest')),
        ]);

        $client = new Client([
            'base_uri' => 'https://api.github.com/',
            'handler' => HandlerStack::create($mock),
        ]);

        $this->expectException(GitHubClientException::class);

        (new LiveGitHubClient($client))->latestRelease('DirectoryLister', 'DirectoryLister');
    }
}
