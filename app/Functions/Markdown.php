<?php

declare(strict_types=1);

namespace App\Functions;

use League\CommonMark\CommonMarkConverter;
use Twig\Markup;

class Markdown extends ViewFunction
{
    private const array REPLACEMENTS = [
        '[!NOTE]' => 'ℹ️',
        '[!TIP]' => '💡',
        '[!IMPORTANT]' => '❕',
        '[!WARNING]' => '⚠️',
        '[!CAUTION]' => '⛔️',
    ];

    public string $name = 'markdown';

    public function __invoke(?string $content = null): Markup
    {
        $replaced = str_replace(
            array_keys(self::REPLACEMENTS),
            array_values(self::REPLACEMENTS),
            (string) $content
        );

        $html = (string) (new CommonMarkConverter)->convert($replaced);

        return new Markup(sprintf('<article class="prose">%s</article>', $html), 'UTF-8');
    }
}
