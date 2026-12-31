<?php

declare(strict_types=1);

namespace uiawesome\html\tests\metadata;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\metadata\NoScript;

/**
 * Unit tests for {@see NoScript} rendering and noscript attribute behavior.
 */
#[Group('metadata')]
final class NoScriptTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <noscript>
            &lt;value&gt;
            </noscript>
            HTML,
            NoScript::tag()->content('<value>')->render(),
            'Inline content must be rendered.',
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <noscript>
            </noscript>
            HTML,
            NoScript::tag()->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <noscript>
            </noscript>
            HTML,
            (string) NoScript::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
