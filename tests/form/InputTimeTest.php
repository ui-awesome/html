<?php

declare(strict_types=1);

namespace uiawesome\html\tests\form;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\form\InputTime;

/**
 * Unit tests for {@see InputTime} rendering and attribute behavior.
 */
#[Group('form')]
final class InputTimeTest extends TestCase
{
    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputtime" type="time">
            HTML,
            InputTime::tag()
                ->id('inputtime')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <input type="time">
            HTML,
            (string) InputTime::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
