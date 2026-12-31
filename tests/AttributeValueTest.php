<?php

declare(strict_types=1);

namespace uiawesome\html\tests;

use Closure;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use Stringable;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\helper\exception\Message as HelperMessage;
use uiawesome\html\tests\provider\AttributeValueProvider;

/**
 * Unit tests for the values that element-specific attributes accept, as the HTML standard defines them.
 *
 * {@see AttributeValueProvider} for test case data providers.
 */
final class AttributeValueTest extends TestCase
{
    /**
     * @param Closure(): Stringable $element
     */
    #[DataProviderExternal(AttributeValueProvider::class, 'omitted')]
    public function testRenderOmitsEmptyValue(Closure $element, string $expected): void
    {
        self::assertSame(
            $expected,
            (string) $element(),
            'Empty value without a meaning must not be rendered.',
        );
    }

    /**
     * @param Closure(): Stringable $element
     */
    #[DataProviderExternal(AttributeValueProvider::class, 'valid')]
    public function testRenderValidValue(Closure $element, string $expected): void
    {
        self::assertMatchesRegularExpression(
            '/^<[a-z]+(?: type="[a-z]+")? ' . preg_quote($expected, '/') . '>/',
            (string) $element(),
            'Valid value must be rendered unchanged.',
        );
    }

    /**
     * @param Closure(): Stringable $element
     */
    #[DataProviderExternal(AttributeValueProvider::class, 'invalid')]
    public function testThrowInvalidArgumentExceptionForInvalidValue(
        Closure $element,
        string $value,
        string $attribute,
        string $expected,
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(Message::ATTRIBUTE_INVALID_VALUE->getMessage($value, $attribute, $expected));

        $element();
    }

    /**
     * @param Closure(): Stringable $element
     */
    #[DataProviderExternal(AttributeValueProvider::class, 'invalidKeyword')]
    public function testThrowInvalidArgumentExceptionForUnknownKeyword(
        Closure $element,
        string $value,
        string $attribute,
        string $keywords,
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(HelperMessage::VALUE_NOT_IN_LIST->getMessage($value, $attribute, $keywords));

        $element();
    }
}
