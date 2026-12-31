<?php

declare(strict_types=1);

namespace uiawesome\html\form\mixin;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `list` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input#list
 */
trait HasList
{
    /**
     * Sets the `list` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Datalist ID, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not an ID.
     *
     * @return static New instance with the updated `list` attribute.
     */
    public function list(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::ID, ElementAttribute::LIST);

        return $this->addAttribute(ElementAttribute::LIST, $value);
    }
}
