<?php

declare(strict_types=1);

namespace uiawesome\html\tests\heading;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\heading\H2;

/**
 * Unit tests for {@see H2} rendering and content behavior.
 */
#[Group('heading')]
final class H2Test extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <h2>
            value
            </h2>
            HTML,
            H2::tag()->content('value')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <h2>
            </h2>
            HTML,
            (string) H2::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
