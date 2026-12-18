<?php

declare(strict_types=1);

namespace Tests\Functions;

use App\Functions\Vite;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;
use Twig\Markup;
use Webmozart\Assert\Assert;

#[CoversClass(Vite::class)]
class ViteTest extends TestCase
{
    #[Test]
    public function it_returns_dev_tags_when_no_manifest_exists(): void
    {
        $this->container->set('manifest_path', $this->filePath('missing-manifest.json'));

        $vite = $this->container->get(Vite::class);
        Assert::isInstanceOf($vite, Vite::class);

        $markup = $vite->__invoke([
            'resources/css/app.css',
            'resources/js/app.js',
        ]);

        $this->assertInstanceOf(Markup::class, $markup);
        $this->assertStringContainsString('http://localhost:5173/@vite/client', (string) $markup);
        $this->assertStringContainsString('http://localhost:5173/resources/css/app.css', (string) $markup);
        $this->assertStringContainsString('http://localhost:5173/resources/js/app.js', (string) $markup);
    }

    #[Test]
    public function it_returns_build_tags_when_a_manifest_exists(): void
    {
        $manifestPath = tempnam(sys_get_temp_dir(), 'manifest');

        if ($manifestPath === false) {
            throw new RuntimeException('Unable to create temporary manifest file');
        }

        file_put_contents($manifestPath, json_encode([
            'resources/css/app.css' => ['file' => 'assets/app.css'],
            'resources/js/app.js' => ['file' => 'assets/app.js'],
        ], flags: JSON_THROW_ON_ERROR));

        try {
            $this->container->set('manifest_path', $manifestPath);

            $vite = $this->container->get(Vite::class);
            Assert::isInstanceOf($vite, Vite::class);

            $markup = $vite->__invoke([
                'resources/css/app.css',
                'resources/js/app.js',
            ]);

            $this->assertSame(
                '<link rel="stylesheet" href="/build/assets/app.css">' . "\n" . '<script type="module" src="/build/assets/app.js"></script>',
                (string) $markup
            );
        } finally {
            unlink($manifestPath);
        }
    }
}
