<?php

declare(strict_types=1);

namespace uiawesome\html\tests\form;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\form\InputDate;

/**
 * Unit tests for {@see InputDate} rendering and attribute behavior.
 */
#[Group('form')]
final class InputDateTest extends TestCase
{
    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputdate" type="date">
            HTML,
            InputDate::tag()->id('inputdate')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <input type="date">
            HTML,
            (string) InputDate::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
