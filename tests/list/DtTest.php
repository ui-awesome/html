<?php

declare(strict_types=1);

namespace uiawesome\html\tests\list;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\list\Dt;

/**
 * Unit tests for {@see Dt} rendering and content behavior.
 */
#[Group('list')]
final class DtTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <dt>
            value
            </dt>
            HTML,
            Dt::tag()->content('value')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <dt>
            </dt>
            HTML,
            (string) Dt::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
