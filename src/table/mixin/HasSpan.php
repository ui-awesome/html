<?php

declare(strict_types=1);

namespace uiawesome\html\table\mixin;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\mixin\HasAttributes;

/**
 * Provides an immutable API for the `span` attribute of columns.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/col#span
 */
trait HasSpan
{
    /**
     * Sets the `span` attribute.
     *
     * @param int|string|null $value Number of consecutive columns ('1' to '1000'), or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not an integer between '1' and '1000'.
     *
     * @return static New instance with the updated `span` attribute.
     */
    public function span(int|string|null $value): static
    {
        AttributeValidator::integer($value, 'span', 1, 1000);

        return $this->addAttribute('span', $value);
    }
}
