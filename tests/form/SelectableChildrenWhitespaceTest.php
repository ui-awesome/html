<?php

declare(strict_types=1);

namespace uiawesome\html\tests\form;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\Markup;
use uiawesome\html\form\{Optgroup, Option, Select};
use uiawesome\html\tests\provider\form\SelectableChildrenWhitespaceProvider;

/**
 * Unit tests for whitespace preservation around deferred select and optgroup children.
 *
 * {@see SelectableChildrenWhitespaceProvider} for test case data providers.
 */
#[Group('form')]
final class SelectableChildrenWhitespaceTest extends TestCase
{
    public function testGetContentWithOptgroupRemainsStableAfterCloning(): void
    {
        $optgroup = Optgroup::tag()
            ->content('Å & ')
            ->option(Option::tag()->value('one')->content('First'))
            ->selectedValues(['one']);

        $originalContent = <<<HTML
            Å &amp; <option value="one" selected>
            First
            </option>
            HTML;

        self::assertSame(
            $originalContent,
            $optgroup->getContent(),
            'Encoded multibyte content must not shift the first child boundary.',
        );

        $clone = clone $optgroup;

        $extended = $clone
            ->content("\n\n你好")
            ->options(
                Option::tag()->value('two')->content('Second'),
                Option::tag()->value('three')->content('Third'),
            )
            ->content('After')
            ->selectedValues(['two']);

        $extendedContent = <<<HTML
            Å &amp; <option value="one">
            First
            </option>

            你好<option value="two" selected>
            Second
            </option>
            <option value="three">
            Third
            </option>
            After
            HTML;

        self::assertSame(
            $extendedContent,
            $extended->getContent(),
            'Cloned optgroups must preserve existing boundaries and locate appended options.',
        );
        self::assertSame(
            $extendedContent,
            $extended->getContent(),
            'Repeated rendering must preserve child boundaries and selection.',
        );
        self::assertSame(
            $originalContent,
            $optgroup->getContent(),
            'Appending to a clone must not change the original content or selection.',
        );
    }

    public function testGetContentWithSelectRemainsStableAfterCloning(): void
    {
        $select = Select::tag()
            ->content('Å & ')
            ->option(Option::tag()->value('one')->content('First'))
            ->value('one');

        $originalContent = <<<HTML
            Å &amp; <option value="one" selected>
            First
            </option>
            HTML;

        self::assertSame(
            $originalContent,
            $select->getContent(),
            'Encoded multibyte content must not shift the first child boundary.',
        );

        $clone = clone $select;

        $extended = $clone
            ->content("\n\n你好")
            ->options(
                Option::tag()->value('two')->content('Second'),
                Option::tag()->value('three')->content('Third'),
            )
            ->content('After')
            ->value('two');

        $extendedContent = <<<HTML
            Å &amp; <option value="one">
            First
            </option>

            你好<option value="two" selected>
            Second
            </option>
            <option value="three">
            Third
            </option>
            After
            HTML;

        self::assertSame(
            $extendedContent,
            $extended->getContent(),
            'Cloned selects must preserve existing boundaries and locate appended options.',
        );
        self::assertSame(
            $extendedContent,
            $extended->getContent(),
            'Repeated rendering must preserve child boundaries and selection.',
        );
        self::assertSame(
            $originalContent,
            $select->getContent(),
            'Appending to a clone must not change the original content or selection.',
        );
    }

    #[DataProviderExternal(SelectableChildrenWhitespaceProvider::class, 'contentAfterOption')]
    public function testRenderWithContentAfterOption(
        Optgroup|Select $element,
        string $content,
        string $expected,
    ): void {
        self::assertSame(
            $expected,
            $element
                ->option(Option::tag()->content('Santiago'))
                ->content($content)
                ->render(),
            'Following content must be separated without losing user whitespace or escaping.',
        );
    }

    #[DataProviderExternal(SelectableChildrenWhitespaceProvider::class, 'contentBeforeOption')]
    public function testRenderWithContentBeforeOption(
        Optgroup|Select $element,
        string $content,
        string $expected,
    ): void {
        self::assertSame(
            $expected,
            $element
                ->content($content)
                ->option(Option::tag()->content('Santiago'))
                ->render(),
            'Preceding content must retain its whitespace without an added separator.',
        );
    }

    public function testRenderWithOptgroupHtmlAfterOption(): void
    {
        self::assertSame(
            <<<HTML
            <optgroup>
            <option>
            Santiago
            </option>
            <span>After</span>
            </optgroup>
            HTML,
            Optgroup::tag()
                ->option(Option::tag()->content('Santiago'))
                ->content(new Markup('<span>After</span>'))
                ->render(),
            'Following raw HTML must be separated without encoding it.',
        );
    }

    public function testRenderWithOptgroupMixedContentPreservesWhitespace(): void
    {
        self::assertSame(
            <<<HTML
            <optgroup>
            Before<option>
            First
            </option>
            Between

            <option>
            Second
            </option>
            After
            </optgroup>
            HTML,
            Optgroup::tag()
                ->content('Before')
                ->option(Option::tag()->content('First'))
                ->content("Between\n\n")
                ->option(Option::tag()->content('Second'))
                ->content('After')
                ->render(),
            'Mixed content must retain its order, blank lines, and existing boundaries.',
        );
    }

    public function testRenderWithOptgroupOptionsPreservesWhitespace(): void
    {
        self::assertSame(
            <<<HTML
            <optgroup>
            <option>
            first

            line

            </option>
            <option>
            A &amp; B
            </option>
            </optgroup>
            HTML,
            Optgroup::tag()->options(
                Option::tag()->content("first\n\nline\n"),
                Option::tag()->content('A & B'),
            )->render(),
            'Deferred option rendering must preserve content and separate only the children.',
        );
    }

    public function testRenderWithSelectHtmlAfterOption(): void
    {
        self::assertSame(
            <<<HTML
            <select>
            <option>
            Santiago
            </option>
            <span>After</span>
            </select>
            HTML,
            Select::tag()
                ->option(Option::tag()->content('Santiago'))
                ->content(new Markup('<span>After</span>'))
                ->render(),
            'Following raw HTML must be separated without encoding it.',
        );
    }

    public function testRenderWithSelectMixedContentPreservesWhitespace(): void
    {
        self::assertSame(
            <<<HTML
            <select>
            Before<option>
            First
            </option>
            Between

            <option>
            Second
            </option>
            After
            </select>
            HTML,
            Select::tag()
                ->content('Before')
                ->option(Option::tag()->content('First'))
                ->content("Between\n\n")
                ->option(Option::tag()->content('Second'))
                ->content('After')
                ->render(),
            'Mixed content must retain its order, blank lines, and existing boundaries.',
        );
    }

    public function testRenderWithSelectOptionsPreservesWhitespace(): void
    {
        self::assertSame(
            <<<HTML
            <select>
            <option>
            first

            line

            </option>
            <option>
            A &amp; B
            </option>
            </select>
            HTML,
            Select::tag()->options(
                Option::tag()->content("first\n\nline\n"),
                Option::tag()->content('A & B'),
            )->render(),
            'Deferred option rendering must preserve content and separate only the children.',
        );
    }
}
