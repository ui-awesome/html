<?php

declare(strict_types=1);

namespace uiawesome\html\tests\metadata;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\validation\Syntax;
use uiawesome\html\core\attribute\values\{Attribute, Target};
use uiawesome\html\metadata\Base;
use uiawesome\html\tests\provider\metadata\BaseProvider;

/**
 * Unit tests for {@see Base} rendering and base attribute behavior.
 *
 * {@see BaseProvider} for test case data providers.
 */
#[Group('metadata')]
final class BaseTest extends TestCase
{
    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <base>
            HTML,
            Base::tag()->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithHref(): void
    {
        self::assertSame(
            <<<HTML
            <base href="value">
            HTML,
            Base::tag()->href('value')->render(),
            "'href' must be serialized.",
        );
    }

    #[DataProviderExternal(BaseProvider::class, 'target')]
    public function testRenderWithTarget(string|Target $value, string $expected): void
    {
        self::assertSame(
            <<<HTML
            <base target="{$expected}">
            HTML,
            Base::tag()->target($value)->render(),
            "'target' must be serialized.",
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            '<base>',
            (string) Base::tag(),
            'Casting to string must produce HTML.',
        );
    }

    public function testThrowInvalidArgumentExceptionWhenSettingTarget(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                '_invalid',
                Attribute::TARGET->value,
                Syntax::NAVIGABLE_TARGET->expected(),
            ),
        );

        Base::tag()->target('_invalid');
    }
}
