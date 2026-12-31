<?php

declare(strict_types=1);

namespace uiawesome\html\tests\sectioning;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\sectioning\Article;

/**
 * Unit tests for {@see Article} rendering and template attribute behavior.
 */
#[Group('sectioning')]
final class ArticleTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <article>
            &lt;value&gt;
            </article>
            HTML,
            Article::tag()->content('<value>')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <article>
            </article>
            HTML,
            (string) Article::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
