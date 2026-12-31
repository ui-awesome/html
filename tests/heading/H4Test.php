<?php

declare(strict_types=1);

namespace uiawesome\html\tests\heading;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\heading\H4;

/**
 * Unit tests for {@see H4} rendering and content behavior.
 */
#[Group('heading')]
final class H4Test extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <h4>
            value
            </h4>
            HTML,
            H4::tag()->content('value')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <h4>
            </h4>
            HTML,
            (string) H4::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
