<?php

declare(strict_types=1);

namespace uiawesome\html\tests\embedded;

use Closure;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\{DataProviderExternal, Group};
use PHPUnit\Framework\TestCase;
use uiawesome\html\core\attribute\values\{Crossorigin, Decoding, Fetchpriority, Loading, Referrerpolicy};
use uiawesome\html\embedded\Img;
use uiawesome\html\helper\exception\Message;
use uiawesome\html\tests\provider\embedded\ImgProvider;

/**
 * Unit tests for {@see Img} rendering and image attribute behavior.
 *
 * {@see ImgProvider} for test case data providers.
 */
#[Group('embedded')]
final class ImgTest extends TestCase
{
    public function testRenderWithAlt(): void
    {
        self::assertSame(
            <<<HTML
            <img alt="value">
            HTML,
            Img::tag()
                ->alt('value')
                ->render(),
            "'alt' must be serialized.",
        );
    }

    #[DataProviderExternal(ImgProvider::class, 'crossorigin')]
    public function testRenderWithCrossorigin(string|Crossorigin $value, string $expected): void
    {
        self::assertSame(
            <<<HTML
            <img crossorigin="{$expected}">
            HTML,
            Img::tag()
                ->crossorigin($value)
                ->render(),
            "'crossorigin' must be serialized.",
        );
    }

    #[DataProviderExternal(ImgProvider::class, 'decoding')]
    public function testRenderWithDecoding(string|Decoding $value, string $expected): void
    {
        self::assertSame(
            <<<HTML
            <img decoding="{$expected}">
            HTML,
            Img::tag()
                ->decoding($value)
                ->render(),
            "'decoding' must be serialized.",
        );
    }

    public function testRenderWithDefaultValues(): void
    {
        self::assertSame(
            <<<HTML
            <img>
            HTML,
            Img::tag()->render(),
            'Bare element must render with no attributes.',
        );
    }

    public function testRenderWithElementtiming(): void
    {
        self::assertSame(
            <<<HTML
            <img elementtiming="value">
            HTML,
            Img::tag()
                ->elementtiming('value')
                ->render(),
            "'elementtiming' must be serialized.",
        );
    }

    #[DataProviderExternal(ImgProvider::class, 'fetchpriority')]
    public function testRenderWithFetchpriority(string|Fetchpriority $value, string $expected): void
    {
        self::assertSame(
            <<<HTML
            <img fetchpriority="{$expected}">
            HTML,
            Img::tag()
                ->fetchpriority($value)
                ->render(),
            "'fetchpriority' must be serialized.",
        );
    }

    public function testRenderWithHeight(): void
    {
        self::assertSame(
            <<<HTML
            <img height="600">
            HTML,
            Img::tag()
                ->height(600)
                ->render(),
            "'height' must be serialized.",
        );
    }

    #[DataProviderExternal(ImgProvider::class, 'ismap')]
    public function testRenderWithIsmap(bool $value, string $expected): void
    {
        self::assertSame(
            $expected,
            Img::tag()
                ->ismap($value)
                ->render(),
            'Boolean attribute must render only when `true`.',
        );
    }

    #[DataProviderExternal(ImgProvider::class, 'loading')]
    public function testRenderWithLoading(string|Loading $value, string $expected): void
    {
        self::assertSame(
            <<<HTML
            <img loading="{$expected}">
            HTML,
            Img::tag()
                ->loading($value)
                ->render(),
            "'loading' must be serialized.",
        );
    }

    #[DataProviderExternal(ImgProvider::class, 'referrerpolicy')]
    public function testRenderWithReferrerpolicy(string|Referrerpolicy $value, string $expected): void
    {
        self::assertSame(
            <<<HTML
            <img referrerpolicy="{$expected}">
            HTML,
            Img::tag()
                ->referrerpolicy($value)
                ->render(),
            "'referrerpolicy' must be serialized.",
        );
    }

    public function testRenderWithSizes(): void
    {
        self::assertSame(
            <<<HTML
            <img sizes="(max-width: 600px) 100vw, 50vw">
            HTML,
            Img::tag()
                ->sizes('(max-width: 600px) 100vw, 50vw')
                ->render(),
            "'sizes' must be serialized.",
        );
    }

    public function testRenderWithSrc(): void
    {
        self::assertSame(
            <<<HTML
            <img src="value">
            HTML,
            Img::tag()
                ->src('value')
                ->render(),
            "'src' must be serialized.",
        );
    }

    public function testRenderWithSrcset(): void
    {
        self::assertSame(
            <<<HTML
            <img srcset="image-320w.jpg 320w, image-480w.jpg 480w">
            HTML,
            Img::tag()
                ->srcset('image-320w.jpg 320w, image-480w.jpg 480w')
                ->render(),
            "'srcset' must be serialized.",
        );
    }

    public function testRenderWithToString(): void
    {
        self::assertSame(
            '<img>',
            (string) Img::tag(),
            'Casting to string must produce HTML.',
        );
    }

    public function testRenderWithUsemap(): void
    {
        self::assertSame(
            <<<HTML
            <img usemap="#map">
            HTML,
            Img::tag()
                ->usemap('#map')
                ->render(),
            "'usemap' must be serialized.",
        );
    }

    public function testRenderWithWidth(): void
    {
        self::assertSame(
            <<<HTML
            <img width="800">
            HTML,
            Img::tag()
                ->width(800)
                ->render(),
            "'width' must be serialized.",
        );
    }

    public function testReturnNewInstanceWhenSettingAttribute(): void
    {
        $img = Img::tag();

        self::assertNotSame(
            $img,
            $img->alt(''),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->crossorigin('anonymous'),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->decoding(null),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->elementtiming(''),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->fetchpriority(null),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->height(null),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->ismap(true),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->loading(null),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->referrerpolicy('origin'),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->sizes(null),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->src(null),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->srcset(null),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->usemap(null),
            'New instance must be returned (immutability).',
        );
        self::assertNotSame(
            $img,
            $img->width(null),
            'New instance must be returned (immutability).',
        );
    }

    /**
     * @param Closure(): Img $setter
     */
    #[DataProviderExternal(ImgProvider::class, 'invalidAttributeValues')]
    public function testThrowInvalidArgumentExceptionForInvalidAttributeValue(
        Closure $setter,
        string $attribute,
        string $allowedValues,
    ): void {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            Message::VALUE_NOT_IN_LIST->getMessage('invalid-value', $attribute, $allowedValues),
        );

        $setter();
    }
}
