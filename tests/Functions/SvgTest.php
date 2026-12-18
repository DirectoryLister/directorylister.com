<?php

declare(strict_types=1);

namespace Tests\Functions;

use App\Functions\Svg;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Twig\Markup;
use Webmozart\Assert\Assert;

#[CoversClass(Svg::class)]
class SvgTest extends TestCase
{
    /** @throws \DOMException */
    #[Test]
    public function it_returns_an_svg_icon(): void
    {
        $svg = $this->container->get(Svg::class);
        Assert::isInstanceOf($svg, Svg::class);

        $markup = $svg->__invoke('brands/github');

        $this->assertInstanceOf(Markup::class, $markup);
        $this->assertStringStartsWith('<svg ', (string) $markup);
        $this->assertStringNotContainsString('class=', (string) $markup);
    }

    /** @throws \DOMException */
    #[Test]
    public function it_adds_classes_to_the_svg_element(): void
    {
        $svg = $this->container->get(Svg::class);
        Assert::isInstanceOf($svg, Svg::class);

        $markup = $svg->__invoke('brands/github', ['size-6', 'fill-current']);

        $this->assertStringContainsString('class="size-6 fill-current"', (string) $markup);
    }
}
