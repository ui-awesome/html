<?php

declare(strict_types=1);

namespace uiawesome\html\embedded\mixin;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{ElementAttribute, Loading};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `loading` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/img#loading
 */
trait HasLoading
{
    /**
     * Sets the `loading` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Loading strategy ('eager' or 'lazy'), or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `loading` attribute.
     *
     * {@see Loading} for predefined enum values.
     */
    public function loading(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Loading::class, ElementAttribute::LOADING);

        return $this->addAttribute(ElementAttribute::LOADING, $value);
    }
}
