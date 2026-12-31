<?php

declare(strict_types=1);

namespace uiawesome\html\tests\list;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\list\Ul;

/**
 * Unit tests for {@see Ul} rendering and unordered list composition behavior.
 */
#[Group('list')]
final class UlTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            value
            </ul>
            HTML,
            Ul::tag()
                ->content('value')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithItems(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            value
            </li>
            </ul>
            HTML,
            Ul::tag()
                ->items('value')
                ->render(),
            'Items must be appended.',
        );
    }

    public function testRenderWithItemsPreservesWhitespace(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            first

            line

            </li>
            <li>
            A &amp; B
            </li>
            </ul>
            HTML,
            Ul::tag()->items("first\n\nline\n", 'A & B')->render(),
            'Item separators must not collapse or append to item content.',
        );
    }

    public function testRenderWithLi(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            <li>
            value
            </li>
            </ul>
            HTML,
            Ul::tag()
                ->li('value')
                ->render(),
            'Li entries must be appended.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <ul>
            </ul>
            HTML,
            (string) Ul::tag(),
            'Casting to string must produce HTML.',
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $ul = Ul::tag();

        self::assertNotSame(
            $ul,
            $ul->items(''),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $ul,
            $ul->li(''),
            'New instance must be returned (immutability).',
        );
    }
}
