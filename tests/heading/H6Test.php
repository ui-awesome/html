<?php

declare(strict_types=1);

namespace uiawesome\html\tests\heading;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\heading\H6;

/**
 * Unit tests for {@see H6} rendering and content behavior.
 */
#[Group('heading')]
final class H6Test extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <h6>
            value
            </h6>
            HTML,
            H6::tag()->content('value')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <h6>
            </h6>
            HTML,
            (string) H6::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
