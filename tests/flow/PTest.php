<?php

declare(strict_types=1);

namespace uiawesome\html\tests\flow;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\flow\P;

/**
 * Unit tests for {@see P} rendering and content behavior.
 */
#[Group('flow')]
final class PTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <p>
            value
            </p>
            HTML,
            P::tag()
                ->content('value')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <p>
            </p>
            HTML,
            (string) P::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
