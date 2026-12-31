<?php

declare(strict_types=1);

namespace uiawesome\html\tests\phrasing;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\phrasing\Code;

/**
 * Identity tests for {@see Code}: tag shape and string casting.
 */
#[Group('phrasing')]
final class CodeTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <code>&lt;value&gt;</code>
            HTML,
            Code::tag()
                ->content('<value>')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <code></code>
            HTML,
            Code::tag()->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <code></code>
            HTML,
            (string) Code::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
