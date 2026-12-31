<?php

declare(strict_types=1);

namespace uiawesome\html\tests\flow;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\flow\Main;

/**
 * Unit tests for {@see Main} rendering and content behavior.
 */
#[Group('flow')]
final class MainTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <main>
            value
            </main>
            HTML,
            Main::tag()
                ->content('value')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <main>
            </main>
            HTML,
            (string) Main::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
