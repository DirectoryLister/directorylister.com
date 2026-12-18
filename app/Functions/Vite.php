<?php

declare(strict_types=1);

namespace App\Functions;

use DI\Attribute\Inject;
use Twig\Markup;
use UnexpectedValueException;
use Webmozart\Assert\Assert;

class Vite extends ViewFunction
{
    public string $name = 'vite';

    #[Inject('manifest_path')]
    private string $manifestPath;

    /** @param list<string> $assets */
    public function __invoke(array $assets): Markup
    {
        $tags = is_file($this->manifestPath) ? $this->getBuildTags($assets) : $this->getDevTags($assets);

        return new Markup(implode("\n", $tags), 'UTF-8');
    }

    /**
     * @param list<string> $assets
     *
     * @return list<string>
     */
    private function getBuildTags(array $assets): array
    {
        $manifest = json_decode((string) file_get_contents($this->manifestPath), true, flags: JSON_THROW_ON_ERROR);
        Assert::isArray($manifest);

        return array_map(function (string $asset) use ($manifest): string {
            $entry = $manifest[$asset] ?? throw new UnexpectedValueException(sprintf('Missing manifest entry: %s', $asset));
            Assert::isArray($entry);

            $file = $entry['file'] ?? throw new UnexpectedValueException(sprintf('Missing manifest file for: %s', $asset));
            Assert::string($file);

            return match (mb_substr($asset, (int) mb_strrpos($asset, '.'))) {
                '.js' => sprintf('<script type="module" src="/build/%s"></script>', $file),
                '.css' => sprintf('<link rel="stylesheet" href="/build/%s">', $file),
                default => throw new UnexpectedValueException(sprintf('Unsupported asset type: %s', $asset))
            };
        }, $assets);
    }

    /**
     * @param list<string> $assets
     *
     * @return list<string>
     */
    private function getDevTags(array $assets): array
    {
        $host = isset($_SERVER['HTTP_HOST']) && is_string($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';

        $tags = array_map(
            static fn (string $asset): string => match (mb_substr($asset, (int) mb_strrpos($asset, '.'))) {
                '.js' => sprintf('<script type="module" src="http://%s:5173/%s"></script>', $host, $asset),
                '.css' => sprintf('<link rel="stylesheet" href="http://%s:5173/%s">', $host, $asset),
                default => throw new UnexpectedValueException(sprintf('Unsupported asset type: %s', $asset))
            },
            $assets
        );

        return array_merge(
            [sprintf('<script type="module" src="http://%s:5173/@vite/client"></script>', $host)],
            $tags
        );
    }
}
