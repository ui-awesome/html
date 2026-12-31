<?php

declare(strict_types=1);

namespace uiawesome\html\tests\phrasing;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\phrasing\Mark;

/**
 * Identity tests for {@see Mark}: tag shape and string casting.
 */
#[Group('phrasing')]
final class MarkTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <mark>&lt;value&gt;</mark>
            HTML,
            Mark::tag()
                ->content('<value>')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <mark></mark>
            HTML,
            Mark::tag()->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <mark></mark>
            HTML,
            (string) Mark::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
