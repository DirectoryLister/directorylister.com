<?php

declare(strict_types=1);

namespace Tests\Controllers;

use App\Clients\GitHub\GitHubClientInterface;
use App\Controllers\IndexController;
use App\Exceptions\GitHubClientException;
use Fig\Http\Message\StatusCodeInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;
use Slim\Psr7\Response;
use Slim\Views\Twig;
use Tests\TestCase;

#[CoversClass(IndexController::class)]
class IndexControllerTest extends TestCase
{
    /** @throws GitHubClientException */
    #[Test]
    public function it_renders_the_index_page_with_the_latest_release(): void
    {
        $release = (object) ['tag_name' => '1.0.0'];

        $github = $this->mock(GitHubClientInterface::class);
        $github->expects($this->once())->method('latestRelease')
            ->with('DirectoryLister', 'DirectoryLister')
            ->willReturn($release);

        $twig = $this->mock(Twig::class);
        $twig->expects($this->once())->method('render')->with($testResponse = new Response, 'index.twig', [
            'release' => $release,
        ])->willReturn(
            $testResponse->withStatus(StatusCodeInterface::STATUS_OK)
        );

        $response = $this->container->call(IndexController::class, ['response' => $testResponse]);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertSame(StatusCodeInterface::STATUS_OK, $response->getStatusCode());
    }

    /** @throws GitHubClientException */
    #[Test]
    public function it_renders_the_twig_templates_with_a_release(): void
    {
        $release = (object) [
            'tag_name' => '3.9.0',
            'name' => '3.9.0',
            'html_url' => 'https://example.com/release',
            'body' => "## Changes\n\n[!NOTE] Test note",
            'assets' => [
                (object) [
                    'name' => 'DirectoryLister-3.9.0.zip',
                    'browser_download_url' => 'https://example.com/download.zip',
                    'content_type' => 'application/zip',
                ],
            ],
        ];

        $github = $this->createStub(GitHubClientInterface::class);
        $github->method('latestRelease')->willReturn($release);
        $this->container->set(GitHubClientInterface::class, $github);

        $response = $this->container->call(IndexController::class, ['response' => new Response]);

        $this->assertInstanceOf(ResponseInterface::class, $response);

        $body = (string) $response->getBody();

        $this->assertSame(StatusCodeInterface::STATUS_OK, $response->getStatusCode());
        $this->assertStringContainsString('href="https://example.com/download.zip"', $body);
        $this->assertMatchesRegularExpression('/<span class="font-bold">\s*zip\s*<\/span>/', $body);
        $this->assertStringContainsString('<article class="prose"><h2>Changes</h2>', $body);
        $this->assertStringContainsString('ℹ️ Test note', $body);
        $this->assertStringNotContainsString('[!NOTE]', $body);
    }

    /** @throws GitHubClientException */
    #[Test]
    public function it_renders_the_twig_templates_with_an_empty_release(): void
    {
        $github = $this->createStub(GitHubClientInterface::class);
        $github->method('latestRelease')->willReturn((object) []);
        $this->container->set(GitHubClientInterface::class, $github);

        $response = $this->container->call(IndexController::class, ['response' => new Response]);

        $this->assertInstanceOf(ResponseInterface::class, $response);

        $body = (string) $response->getBody();

        $this->assertSame(StatusCodeInterface::STATUS_OK, $response->getStatusCode());
        $this->assertStringContainsString('Directory Lister', $body);
        $this->assertStringContainsString('<article class="prose"></article>', $body);
    }
}
