<?php

declare(strict_types=1);

namespace uiawesome\html\form\mixin;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\Target;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\form\values\{Enctype, Method};
use UnitEnum;

/**
 * Provides an immutable API for the attributes with which a submit button overrides those of its form.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/button#formaction
 */
trait HasFormSubmission
{
    /**
     * Sets the `formaction` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value URL for form submission, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `formaction` attribute.
     */
    public function formaction(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, 'formaction');

        return $this->addAttribute('formaction', $value);
    }

    /**
     * Sets the `formenctype` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Encoding type for form submission, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `formenctype` attribute.
     *
     * {@see Enctype} for predefined enum values.
     */
    public function formenctype(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Enctype::class, 'formenctype');

        return $this->addAttribute('formenctype', $value);
    }

    /**
     * Sets the `formmethod` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value HTTP method for form submission, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `formmethod` attribute.
     *
     * {@see Method} for predefined enum values.
     */
    public function formmethod(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Method::class, 'formmethod');

        return $this->addAttribute('formmethod', $value);
    }

    /**
     * Sets the `formnovalidate` attribute.
     *
     * @param bool|null $value Whether to bypass form validation, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `formnovalidate` attribute.
     */
    public function formnovalidate(bool|null $value): static
    {
        return $this->addAttribute('formnovalidate', $value);
    }

    /**
     * Sets the `formtarget` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Browsing context for form submission response, or `null` to remove
     * the attribute.
     *
     * @throws InvalidArgumentException If the value is not a target name or keyword.
     *
     * @return static New instance with the updated `formtarget` attribute.
     *
     * {@see Target} for predefined enum values.
     */
    public function formtarget(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NAVIGABLE_TARGET, 'formtarget');

        return $this->addAttribute('formtarget', $value);
    }
}
