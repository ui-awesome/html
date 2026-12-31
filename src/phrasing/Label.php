<?php

declare(strict_types=1);

namespace uiawesome\html\phrasing;

use InvalidArgumentException;
use Override;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Renders the HTML `<label>` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/label
 * {@see BaseInline} for the base implementation.
 */
final class Label extends BaseInline
{
    /**
     * Sets the `for` attribute.
     *
     * @param string|null $value ID of a labelable form-related element in the same document as the label element, or
     * `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not an ID.
     *
     * @return static New instance with the updated `for` attribute.
     */
    public function for(string|null $value = null): static
    {
        AttributeValidator::syntax($value, Syntax::ID, 'for');

        return $this->addAttribute('for', $value);
    }

    /**
     * Returns the tag enumeration for the `<label>` element.
     *
     * @return Inline Tag enumeration instance for `<label>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::LABEL;
    }
}
