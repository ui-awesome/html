<?php

declare(strict_types=1);

namespace uiawesome\html\tests\form;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\form\InputDateTimeLocal;

/**
 * Unit tests for {@see InputDateTimeLocal} rendering and attribute behavior.
 */
#[Group('form')]
final class InputDateTimeLocalTest extends TestCase
{
    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputdatetimelocal" type="datetime-local">
            HTML,
            InputDateTimeLocal::tag()->id('inputdatetimelocal')->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <input type="datetime-local">
            HTML,
            (string) InputDateTimeLocal::tag(),
            'Casting to string must produce HTML.',
        );
    }
}
