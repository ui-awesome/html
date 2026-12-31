<?php

declare(strict_types=1);

namespace uiawesome\html\tests\sectioning;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\sectioning\Aside;

/**
 * Unit tests for {@see Aside} rendering and template attribute behavior.
 */
#[Group('sectioning')]
final class AsideTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <aside>
            &lt;value&gt;
            </aside>
            HTML,
            Aside::tag()->content('<value>')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <aside>
            </aside>
            HTML,
            (string) Aside::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
