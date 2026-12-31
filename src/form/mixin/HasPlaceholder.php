<?php

declare(strict_types=1);

namespace uiawesome\html\form\mixin;

use Stringable;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\contracts\form\PlaceholderInterface;
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the `placeholder` attribute.
 *
 * Satisfies {@see PlaceholderInterface} for the controls that declare it.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/placeholder
 */
trait HasPlaceholder
{
    /**
     * Sets the `placeholder` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Placeholder text, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `placeholder` attribute.
     */
    public function placeholder(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(Attribute::PLACEHOLDER, $value);
    }
}
