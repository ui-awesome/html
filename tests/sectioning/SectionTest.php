<?php

declare(strict_types=1);

namespace uiawesome\html\tests\sectioning;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\sectioning\Section;

/**
 * Unit tests for {@see Section} rendering and template attribute behavior.
 */
#[Group('sectioning')]
final class SectionTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <section>
            &lt;value&gt;
            </section>
            HTML,
            Section::tag()->content('<value>')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <section>
            </section>
            HTML,
            (string) Section::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
