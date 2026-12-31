<?php

declare(strict_types=1);

namespace uiawesome\html\form\mixin;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `dirname` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/dirname
 */
trait HasDirname
{
    /**
     * Sets the `dirname` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Name of the field that submits the text direction, or `null` to
     * remove the attribute.
     *
     * @throws InvalidArgumentException If the value is empty.
     *
     * @return static New instance with the updated `dirname` attribute.
     */
    public function dirname(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_EMPTY, Attribute::DIRNAME);

        return $this->addAttribute(Attribute::DIRNAME, $value);
    }
}
