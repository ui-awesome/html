<?php

declare(strict_types=1);

namespace uiawesome\html\tests\form;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\form\InputWeek;

/**
 * Unit tests for {@see InputWeek} rendering and attribute behavior.
 */
#[Group('form')]
final class InputWeekTest extends TestCase
{
    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputweek" type="week">
            HTML,
            InputWeek::tag()->id('inputweek')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <input type="week">
            HTML,
            (string) InputWeek::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
