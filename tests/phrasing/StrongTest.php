<?php

declare(strict_types=1);

namespace uiawesome\html\tests\phrasing;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\phrasing\Strong;

/**
 * Identity tests for {@see Strong}: tag shape and string casting.
 */
#[Group('phrasing')]
final class StrongTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <strong>&lt;value&gt;</strong>
            HTML,
            Strong::tag()
                ->content('<value>')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <strong></strong>
            HTML,
            Strong::tag()->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <strong></strong>
            HTML,
            (string) Strong::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
