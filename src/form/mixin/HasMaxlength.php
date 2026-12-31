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
 * Provides an immutable API for the `maxlength` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/maxlength
 */
trait HasMaxlength
{
    /**
     * Sets the `maxlength` attribute.
     *
     * @param int|string|Stringable|UnitEnum|null $value Maximum length. Must be '>= 0', or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is not an integer '>= 0'.
     *
     * @return static New instance with the updated `maxlength` attribute.
     */
    public function maxlength(int|string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::integer($value, Attribute::MAXLENGTH);

        return $this->addAttribute(Attribute::MAXLENGTH, $value);
    }
}
