<?php

declare(strict_types=1);

namespace uiawesome\html\tests\form;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\form\InputHidden;

/**
 * Unit tests for {@see InputHidden} rendering and hidden value behavior.
 */
#[Group('form')]
final class InputHiddenTest extends TestCase
{
    public function testGetAttributeReturnsDefaultWhenMissing(): void
    {
        self::assertSame(
            'value',
            InputHidden::tag()
                ->getAttribute('class', 'value'),
            'Default fallback must be returned.',
        );
    }

    public function testGetAttributesReturnsAssignedAttributes(): void
    {
        self::assertSame(
            [
                'type' => Type::HIDDEN,
                'class' => 'value',
            ],
            InputHidden::tag()
                ->addAttribute('class', 'value')
                ->getAttributes(),
            'Assigned attributes must be returned.',
        );
    }

    public function testRenderWithAutocomplete(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputhidden" type="hidden" autocomplete="transaction-currency">
            HTML,
            InputHidden::tag()
                ->autocomplete('transaction-currency')
                ->id('inputhidden')
                ->render(),
            "'autocomplete' must be serialized.",
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputhidden" type="hidden">
            HTML,
            InputHidden::tag()
                ->id('inputhidden')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <input type="hidden">
            HTML,
            (string) InputHidden::tag(),
            'Casting to string must produce HTML.',
        );
    }

    public function testRenderWithValue(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputhidden" type="hidden" value="value">
            HTML,
            InputHidden::tag()
                ->id('inputhidden')
                ->value('value')
                ->render(),
            "'value' must be serialized.",
        );
    }
}
