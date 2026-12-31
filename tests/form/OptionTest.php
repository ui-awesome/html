<?php

declare(strict_types=1);

namespace uiawesome\html\tests\form;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\form\Option;

/**
 * Unit tests for {@see Option} rendering and option attribute behavior.
 */
#[Group('form')]
final class OptionTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <option>
            Santiago
            </option>
            HTML,
            Option::tag()->content('Santiago')->render(),
            'Inline content must be rendered.',
        );
    }

    public function testRenderWithDisabled(): void
    {
        self::assertSame(
            <<<HTML
            <option disabled>
            </option>
            HTML,
            Option::tag()->disabled(true)->render(),
            "'disabled' must be serialized.",
        );
    }

    public function testRenderWithLabel(): void
    {
        self::assertSame(
            <<<HTML
            <option label="Santiago">
            </option>
            HTML,
            Option::tag()->label('Santiago')->render(),
            "'label' must be serialized.",
        );
    }

    public function testRenderWithSelected(): void
    {
        self::assertSame(
            <<<HTML
            <option selected>
            </option>
            HTML,
            Option::tag()->selected(true)->render(),
            "'selected' must be serialized.",
        );
    }

    public function testRenderWithSelectedValuesInAnyOrder(): void
    {
        $option = Option::tag();

        foreach (
            [
                $option->selectedValues(['5'])->value(5)->selected(false),
                $option->selected(false)->value(5)->selectedValues(['5']),
            ] as $selected
        ) {
            self::assertSame(
                "<option value=\"5\" selected>\n</option>",
                $selected->render(),
                'Values of the parent element must decide.',
            );
        }

        self::assertSame(
            "<option value=\"5\">\n</option>",
            $option->selectedValues(['6'])->selected(true)->value(5)->render(),
            'Option outside the selection must not be selected.',
        );
        self::assertNotSame(
            $option,
            $option->selectedValues([]),
            'New instance must be returned (immutability).',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <option>
            </option>
            HTML,
            (string) Option::tag(),
            'Casting to string must produce HTML.',
        );
    }

    public function testRenderWithValue(): void
    {
        self::assertSame(
            <<<HTML
            <option value="1">
            </option>
            HTML,
            Option::tag()->value(1)->render(),
            "'value' must be serialized.",
        );
    }
}
