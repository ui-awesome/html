<?php

declare(strict_types=1);

namespace uiawesome\html\tests\flow;

use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\flow\{Div, Pre};
use uiawesome\html\tests\provider\flow\PreWhitespaceProvider;

/**
 * Unit tests for whitespace preservation in {@see Pre}.
 *
 * {@see PreWhitespaceProvider} for test case data providers.
 */
#[Group('flow')]
final class PreWhitespaceTest extends TestCase
{
    public function testRenderInsideTwoBlocksPreservesContent(): void
    {
        $pre = Pre::tag()->content("\n  first\n\n    second\n");

        self::assertSame(
            <<<HTML
            <div>
            <div>
            <pre>

              first

                second
            </pre>
            </div>
            </div>
            HTML,
            Div::tag()->content(Div::tag()->content($pre))->render(),
            'Enclosing blocks must preserve preformatted whitespace.',
        );
    }

    #[DataProviderExternal(PreWhitespaceProvider::class, 'content')]
    public function testRenderWithContentPreservesWhitespace(string $content, string $expected): void
    {
        self::assertSame(
            $expected,
            Pre::tag()
                ->content($content)
                ->render(),
            'Preformatted content must retain its whitespace and remain encoded.',
        );
    }
}
