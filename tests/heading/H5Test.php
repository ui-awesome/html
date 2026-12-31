<?php

declare(strict_types=1);

namespace uiawesome\html\tests\heading;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\heading\H5;

/**
 * Unit tests for {@see H5} rendering and content behavior.
 */
#[Group('heading')]
final class H5Test extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <h5>
            value
            </h5>
            HTML,
            H5::tag()->content('value')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <h5>
            </h5>
            HTML,
            (string) H5::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
