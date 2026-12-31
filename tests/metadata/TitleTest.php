<?php

declare(strict_types=1);

namespace uiawesome\html\tests\metadata;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\metadata\Title;

/**
 * Unit tests for {@see Title} rendering and title attribute behavior.
 */
#[Group('metadata')]
final class TitleTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <title>
            &lt;value&gt;
            </title>
            HTML,
            Title::tag()->content('<value>')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <title>
            </title>
            HTML,
            Title::tag()->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <title>
            </title>
            HTML,
            (string) Title::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
