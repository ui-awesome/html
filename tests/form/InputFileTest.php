<?php

declare(strict_types=1);

namespace uiawesome\html\tests\form;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group, TestWith};
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\validation\Syntax;
use uiawesome\html\core\attribute\values\{GlobalAttribute, Type};
use uiawesome\html\form\InputFile;
use uiawesome\html\form\values\Capture;
use uiawesome\html\tests\provider\form\InputFileProvider;
use UnitEnum;

/**
 * Unit tests for {@see InputFile} rendering and file selection attribute behavior.
 *
 * Global attribute, ARIA, data, event, and content behavior is covered once for the shared `BaseInput`
 * render path by {@see \uiawesome\html\tests\form\InputMonthTest}.
 */
#[Group('form')]
final class InputFileTest extends TestCase
{
    public function testGetAttributeReturnsDefaultWhenMissing(): void
    {
        self::assertSame(
            'value',
            InputFile::tag()
                ->getAttribute('class', 'value'),
            'Default fallback must be returned.',
        );
    }

    #[DataProviderExternal(InputFileProvider::class, 'names')]
    public function testGetAttributesAndRenderWithName(
        string|Stringable|UnitEnum|null $name,
        bool $multiple,
        string|null $expectedName,
        string $expectedHtml,
    ): void {
        $input = InputFile::tag()
            ->name('original')
            ->addAttribute('value', 'not-allowed');

        $named = $input
            ->name($name)
            ->multiple($multiple);

        $attributes = $named->getAttributes();

        self::assertSame(
            $expectedName,
            $attributes['name'] ?? null,
            'File names must be normalized for the selected mode.',
        );
        self::assertSame(
            $multiple,
            $attributes['multiple'] ?? null,
            'The multiple attribute must be preserved.',
        );
        self::assertArrayNotHasKey(
            'value',
            $attributes,
            'File inputs must omit the value attribute.',
        );
        self::assertSame(
            $expectedHtml,
            $named->render(),
            'The normalized name must render in the selected mode.',
        );
        self::assertSame(
            'original',
            $input->getAttribute('name'),
            'Naming a clone must preserve the original name.',
        );
        self::assertSame(
            $name,
            $named->getAttribute('name'),
            'Normalization must not change the stored name.',
        );
    }

    public function testGetAttributesReturnsAssignedAttributes(): void
    {
        self::assertSame(
            [
                'type' => Type::FILE,
                'class' => 'value',
            ],
            InputFile::tag()
                ->addAttribute('class', 'value')
                ->getAttributes(),
            'Assigned attributes must be returned.',
        );
    }

    public function testRenderWithAccept(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputfile" type="file" accept="image/*">
            HTML,
            InputFile::tag()
                ->accept('image/*')
                ->id('inputfile')
                ->render(),
            "'accept' must be serialized.",
        );
    }

    public function testRenderWithAutofocus(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputfile" type="file" autofocus>
            HTML,
            InputFile::tag()
                ->autofocus(true)
                ->id('inputfile')
                ->render(),
            "'autofocus' must be serialized.",
        );
    }

    #[TestWith(['user', 'user'], 'string')]
    #[TestWith([Capture::ENVIRONMENT, 'environment'], 'enum')]
    public function testRenderWithCapture(string|Capture $value, string $expected): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputfile" type="file" capture="{$expected}">
            HTML,
            InputFile::tag()
                ->capture($value)
                ->id('inputfile')
                ->render(),
            "'capture' must be serialized.",
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputfile" type="file">
            HTML,
            InputFile::tag()
                ->id('inputfile')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithMultiple(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputfile" name="value[]" type="file" multiple>
            HTML,
            InputFile::tag()
                ->id('inputfile')
                ->multiple(true)
                ->name('value')
                ->render(),
            "'multiple' must be serialized.",
        );
    }

    public function testRenderWithName(): void
    {
        $input = InputFile::tag()->name('uploads');

        self::assertSame(
            'uploads',
            $input->getAttributes()['name'] ?? null,
            'A configured name must not become arrayable unless multiple selection is enabled.',
        );
        self::assertSame(
            '<input name="uploads" type="file">',
            $input->render(),
            'File inputs must use single-file naming by default.',
        );
    }

    /**
     * @param mixed[] $attributes
     */
    #[TestWith([[]])]
    #[TestWith([['name' => '']])]
    public function testRenderWithoutNameWithMultiple(array $attributes): void
    {
        $input = InputFile::tag()
            ->attributes($attributes)
            ->multiple(true);

        self::assertArrayNotHasKey(
            'name',
            $input->getAttributes(),
            'Multiple selection must not create a name when none is configured.',
        );
        self::assertSame(
            '<input type="file" multiple>',
            $input->render(),
            'A nameless multiple-file input must omit the name attribute.',
        );
    }

    public function testRenderWithRequired(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputfile" type="file" required>
            HTML,
            InputFile::tag()
                ->id('inputfile')
                ->required(true)
                ->render(),
            "'required' must be serialized.",
        );
    }

    public function testRenderWithTabindex(): void
    {
        self::assertSame(
            <<<HTML
            <input id="inputfile" type="file" tabindex="1">
            HTML,
            InputFile::tag()
                ->id('inputfile')
                ->tabIndex(1)
                ->render(),
            "'tabindex' must be serialized.",
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <input type="file">
            HTML,
            (string) InputFile::tag(),
            'Casting to string must produce HTML.',
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $inputFile = InputFile::tag();

        self::assertNotSame(
            $inputFile,
            $inputFile->capture(true),
            'New instance must be returned (immutability).',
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

        InputFile::tag()->tabIndex('invalid-value');
    }
}
