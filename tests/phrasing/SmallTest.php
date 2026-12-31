<?php

declare(strict_types=1);

namespace uiawesome\html\tests\phrasing;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\phrasing\Small;

/**
 * Identity tests for {@see Small}: tag shape and string casting.
 */
#[Group('phrasing')]
final class SmallTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <small>&lt;value&gt;</small>
            HTML,
            Small::tag()
                ->content('<value>')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <small></small>
            HTML,
            Small::tag()->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <small></small>
            HTML,
            (string) Small::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
