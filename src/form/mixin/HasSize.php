<?php

declare(strict_types=1);

namespace uiawesome\html\form\mixin;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `size` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/size
 */
trait HasSize
{
    /**
     * Sets the `size` attribute.
     *
     * @param int|string|Stringable|UnitEnum|null $value Size value. Must be '>= 1', or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not an integer '>= 1'.
     *
     * @return static New instance with the updated `size` attribute.
     */
    public function size(int|string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::integer($value, Attribute::SIZE, 1);

        return $this->addAttribute(Attribute::SIZE, $value);
    }
}
