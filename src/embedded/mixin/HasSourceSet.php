<?php

declare(strict_types=1);

namespace uiawesome\html\embedded\mixin;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `sizes` and `srcset` attributes of responsive images.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Guides/Responsive_images
 */
trait HasSourceSet
{
    /**
     * Sets the `sizes` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Comma-separated widths of the image with media conditions, or `null`
     * to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `sizes` attribute.
     */
    public function sizes(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, ElementAttribute::SIZES);

        return $this->addAttribute(ElementAttribute::SIZES, $value);
    }

    /**
     * Sets the `srcset` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Comma-separated image URLs with size descriptors, or `null` to
     * remove the attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `srcset` attribute.
     */
    public function srcset(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, 'srcset');

        return $this->addAttribute('srcset', $value);
    }
}
