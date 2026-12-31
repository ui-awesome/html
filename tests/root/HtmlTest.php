<?php

declare(strict_types=1);

namespace uiawesome\html\tests\root;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\root\Html;

/**
 * Unit tests for {@see Html} rendering and template attribute behavior.
 */
#[Group('root')]
final class HtmlTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <html>
            &lt;value&gt;
            </html>
            HTML,
            Html::tag()->content('<value>')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <html>
            </html>
            HTML,
            (string) Html::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
