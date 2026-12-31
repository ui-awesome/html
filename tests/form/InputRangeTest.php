<?php

declare(strict_types=1);

namespace uiawesome\html\tests\form;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\validation\Syntax;
use uiawesome\html\core\attribute\values\{GlobalAttribute, Type};
use uiawesome\html\form\InputRange;

/**
 * Unit tests for {@see InputRange} rendering and slider range attribute behavior.
 */
#[Group('form')]
final class InputRangeTest extends TestCase
{
    public function testGetAttributeReturnsDefaultWhenMissing(): void
    {
        self::assertSame(
            'value',
            InputRange::tag()
                ->getAttribute('class', 'value'),
            'Default fallback must be returned.',
        );
    }

    public function testGetAttributesReturnsAssignedAttributes(): void
    {
        self::assertSame(
            [
                'type' => Type::RANGE,
                'class' => 'value',
            ],
            InputRange::tag()
                ->addAttribute('class', 'value')
                ->getAttributes(),
            'Assigned attributes must be returned.',
        );
    }

    public function testRenderWithAutocomplete(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputrange" type="range" autocomplete="on">
            HTML,
            InputRange::tag()
                ->autocomplete('on')
                ->id('inputrange')
                ->render(),
            "'autocomplete' must be serialized.",
        );
    }

    public function testRenderWithAutofocus(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputrange" type="range" autofocus>
            HTML,
            InputRange::tag()
                ->autofocus(true)
                ->id('inputrange')
                ->render(),
            "'autofocus' must be serialized.",
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputrange" type="range">
            HTML,
            InputRange::tag()
                ->id('inputrange')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithList(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputrange" type="range" list="value">
            HTML,
            InputRange::tag()
                ->id('inputrange')
                ->list('value')
                ->render(),
            "'list' must be serialized.",
        );
    }

    public function testRenderWithMax(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputrange" type="range" max="100">
            HTML,
            InputRange::tag()
                ->id('inputrange')
                ->max(100)
                ->render(),
            "'max' must be serialized.",
        );
    }

    public function testRenderWithMin(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputrange" type="range" min="10">
            HTML,
            InputRange::tag()
                ->id('inputrange')
                ->min(10)
                ->render(),
            "'min' must be serialized.",
        );
    }

    public function testRenderWithMinAndMax(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputrange" type="range" min="10" max="100">
            HTML,
            InputRange::tag()
                ->id('inputrange')
                ->min(10)
                ->max(100)
                ->render(),
            'min and max must be serialized together.',
        );
    }

    public function testRenderWithStep(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputrange" type="range" step="2">
            HTML,
            InputRange::tag()
                ->id('inputrange')
                ->step(2)
                ->render(),
            "'step' must be serialized.",
        );
    }

    public function testRenderWithStepAny(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputrange" type="range" step="any">
            HTML,
            InputRange::tag()
                ->id('inputrange')
                ->step('any')
                ->render(),
            'step must accept the literal `any`.',
        );
    }

    public function testRenderWithTabindex(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputrange" type="range" tabindex="1">
            HTML,
            InputRange::tag()
                ->id('inputrange')
                ->tabIndex(1)
                ->render(),
            "'tabindex' must be serialized.",
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <input type="range">
            HTML,
            (string) InputRange::tag(),
            'Casting to string must produce HTML.',
        );
    }

    public function testRenderWithValue(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputrange" type="range" value="50">
            HTML,
            InputRange::tag()
                ->id('inputrange')
                ->value(50)
                ->render(),
            "'value' must be serialized.",
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingTabindex(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                'invalid-value',
                GlobalAttribute::TABINDEX->value,
                Syntax::INTEGER->expected(),
            ),
        );

        InputRange::tag()->tabIndex('invalid-value');
    }
}
