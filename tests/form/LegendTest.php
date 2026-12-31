<?php

declare(strict_types=1);

namespace uiawesome\html\tests\form;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\form\Legend;

/**
 * Unit tests for {@see Legend} rendering and attribute behavior.
 */
#[Group('form')]
final class LegendTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <legend>
            value
            </legend>
            HTML,
            Legend::tag()
                ->content('value')
                ->render(),
            'Inline content must be rendered.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <legend>
            </legend>
            HTML,
            (string) Legend::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
