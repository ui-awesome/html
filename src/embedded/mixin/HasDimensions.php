<?php

declare(strict_types=1);

namespace uiawesome\html\embedded\mixin;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `height` and `width` attributes.
 *
 * @mixin HasAttributes
 *
 * @see https://html.spec.whatwg.org/multipage/embedded-content-other.html#dimension-attributes
 */
trait HasDimensions
{
    /**
     * Sets the `height` attribute.
     *
     * @param int|string|Stringable|UnitEnum|null $value Height in CSS pixels, without a unit. Must be '>= 0', or `null`
     * to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not an integer '>= 0'.
     *
     * @return static New instance with the updated `height` attribute.
     */
    public function height(int|string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::integer($value, ElementAttribute::HEIGHT);

        return $this->addAttribute(ElementAttribute::HEIGHT, $value);
    }

    /**
     * Sets the `width` attribute.
     *
     * @param int|string|Stringable|UnitEnum|null $value Width in CSS pixels, without a unit. Must be '>= 0', or `null`
     * to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not an integer '>= 0'.
     *
     * @return static New instance with the updated `width` attribute.
     */
    public function width(int|string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::integer($value, ElementAttribute::WIDTH);

        return $this->addAttribute(ElementAttribute::WIDTH, $value);
    }
}
