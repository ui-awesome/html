<?php

declare(strict_types=1);

namespace uiawesome\html\tests\list;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\list\Li;

/**
 * Unit tests for {@see Li} rendering and content behavior.
 */
#[Group('list')]
final class LiTest extends TestCase
{
    public function testRenderWithoutValue(): void
    {
        self::assertSame(
            <<<HTML
            <li>
            value
            </li>
            HTML,
            Li::tag()->content('value')->render(),
            'Content must be rendered correctly.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <li>
            </li>
            HTML,
            (string) Li::tag(),
            'Casting to string must produce HTML.',
        );
    }

    public function testRenderWithValue(): void
    {
        self::assertSame(
            <<<HTML
            <li value="3">
            </li>
            HTML,
            Li::tag()->value(3)->render(),
            "'value' must be serialized.",
        );
    }
}
