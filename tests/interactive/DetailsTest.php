<?php

declare(strict_types=1);

namespace uiawesome\html\tests\interactive;

use PHPForge\Support\Stub\BackedString;
use PHPUnit\Framework\Attributes\{Group, TestWith};
use PHPUnit\Framework\TestCase;
use uiawesome\html\interactive\{Details, Summary};

/**
 * Unit tests for {@see Details} rendering and disclosure attribute behavior.
 */
#[Group('interactive')]
final class DetailsTest extends TestCase
{
    public function testRenderWithContent(): void
    {
        self::assertSame(
            <<<HTML
            <details>
            value
            </details>
            HTML,
            Details::tag()
                ->content('value')
                ->render(),
            'Bare element must render with no attributes.',
        );
    }

    #[TestWith(['requirements', 'requirements'], 'string')]
    #[TestWith([BackedString::VALUE, 'value'], 'enum')]
    public function testRenderWithName(string|BackedString $value, string $expected): void
    {
        self::assertSame(
            <<<HTML
            <details name="{$expected}">
            </details>
            HTML,
            Details::tag()
                ->name($value)
                ->render(),
            "'name' must be serialized.",
        );
    }

    public function testRenderWithOpen(): void
    {
        self::assertSame(
            <<<HTML
            <details open>
            </details>
            HTML,
            Details::tag()
                ->open(true)
                ->render(),
            "'open' must be serialized.",
        );
    }

    public function testRenderWithSummary(): void
    {
        self::assertSame(
            <<<HTML
            <details>
            <summary>
            System requirements
            </summary>
            </details>
            HTML,
            Details::tag()
                ->summary('System requirements')
                ->render(),
            'Summary must accept a string.',
        );
    }

    public function testRenderWithSummaryInAnyOrder(): void
    {
        $expected = "<details>\n<summary>\nMore\n</summary>\nText\n</details>";

        self::assertSame(
            $expected,
            Details::tag()->summary('Less')->summary('More')->content('Text')->render(),
            'Summary must replace the one set before.',
        );
        self::assertSame(
            $expected,
            Details::tag()->content('Text')->summary('More')->render(),
            'Summary must come first.',
        );
    }

    public function testRenderWithSummaryPreservesWhitespaceOfContent(): void
    {
        self::assertSame(
            <<<HTML
            <details>
            <summary>
            A &amp; B
            </summary>




            </details>
            HTML,
            Details::tag()->content("\n")->summary('A & B')->content("\n\n")->render(),
            'Summary must come first, and the whitespace of the content must be kept.',
        );
    }

    public function testRenderWithSummaryUsingElement(): void
    {
        self::assertSame(
            <<<HTML
            <details>
            <summary>
            System requirements
            </summary>
            </details>
            HTML,
            Details::tag()
                ->summary(Summary::tag()->content('System requirements'))
                ->render(),
            'Summary must accept a Summary instance.',
        );
    }

    public function testRenderWithSummaryUsingNull(): void
    {
        self::assertSame(
            <<<HTML
            <details>
            </details>
            HTML,
            Details::tag()
                ->summary(null)
                ->render(),
            'Summary must accept `null` to drop the element.',
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            <<<HTML
            <details>
            </details>
            HTML,
            (string) Details::tag(),
            'Casting to string must produce HTML.',
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $details = Details::tag();

        self::assertNotSame(
            $details,
            $details->open(null),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $details,
            $details->summary('More'),
            'New instance must be returned (immutability).',
        );
    }
}
