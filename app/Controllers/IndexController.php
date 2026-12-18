<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Clients\GitHub\GitHubClientInterface;
use App\Exceptions\GitHubClientException;
use DI\Attribute\Inject;
use Psr\Http\Message\ResponseInterface;
use Slim\Psr7\Response;
use Slim\Views\Twig;

class IndexController
{
    #[Inject(GitHubClientInterface::class)]
    private GitHubClientInterface $github;

    public function __construct(
        private Twig $view,
    ) {}

    /** @throws GitHubClientException */
    public function __invoke(Response $response): ResponseInterface
    {
        return $this->view->render($response, 'index.twig', [
            'release' => $this->github->latestRelease('DirectoryLister', 'DirectoryLister'),
        ]);
    }
}
