<?php

declare(strict_types=1);

namespace uiawesome\html\tests\phrasing;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\phrasing\Em;

/**
 * Identity tests for {@see Em}: tag shape and string casting.
 */
#[Group('phrasing')]
final class EmTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <em>&lt;value&gt;</em>
            HTML,
            Em::tag()
                ->content('<value>')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <em></em>
            HTML,
            Em::tag()->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <em></em>
            HTML,
            (string) Em::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
