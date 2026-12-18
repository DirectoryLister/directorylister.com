<?php

declare(strict_types=1);

namespace Tests\Functions;

use App\Functions\Markdown;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Twig\Markup;

#[CoversClass(Markdown::class)]
class MarkdownTest extends TestCase
{
    #[Test]
    public function it_renders_markdown_inside_a_prose_article(): void
    {
        $markup = (new Markdown)->__invoke('# Heading');

        $this->assertInstanceOf(Markup::class, $markup);
        $this->assertSame(
            "<article class=\"prose\"><h1>Heading</h1>\n</article>",
            (string) $markup
        );
    }

    #[Test]
    public function it_replaces_github_alert_markers(): void
    {
        $markup = (string) (new Markdown)->__invoke('[!NOTE]');
        $this->assertStringContainsString('ℹ️', $markup);
        $this->assertStringNotContainsString('[!NOTE]', $markup);

        $markup = (string) (new Markdown)->__invoke('[!TIP]');
        $this->assertStringContainsString('💡', $markup);

        $markup = (string) (new Markdown)->__invoke('[!IMPORTANT]');
        $this->assertStringContainsString('❕', $markup);

        $markup = (string) (new Markdown)->__invoke('[!WARNING]');
        $this->assertStringContainsString('⚠️', $markup);

        $markup = (string) (new Markdown)->__invoke('[!CAUTION]');
        $this->assertStringContainsString('⛔️', $markup);
    }

    #[Test]
    public function it_handles_missing_content(): void
    {
        $markup = (new Markdown)->__invoke();

        $this->assertInstanceOf(Markup::class, $markup);
        $this->assertSame('<article class="prose"></article>', (string) $markup);
    }
}
