<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\{HasName, HasRel, HasTarget};
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\{Attribute, Charset};
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;
use uiawesome\html\form\values\{Autocomplete, Enctype, Method};
use UnitEnum;

/**
 * Renders the HTML `<form>` element for submitting user data.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/form
 * {@see BaseBlock} for the base implementation.
 */
final class Form extends BaseBlock
{
    use HasName;
    use HasRel;
    use HasTarget;

    /**
     * Sets the `accept-charset` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Character encoding for form submission, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is not 'utf-8'.
     *
     * @return static New instance with the updated `accept-charset` attribute.
     */
    public function acceptCharset(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Charset::class, 'accept-charset');

        return $this->addAttribute('accept-charset', $value);
    }

    /**
     * Sets the `action` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value URL that processes the form submission, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `action` attribute.
     */
    public function action(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, 'action');

        return $this->addAttribute('action', $value);
    }

    /**
     * Sets the `autocomplete` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Autocomplete value, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not 'off' or 'on'.
     *
     * @return static New instance with the updated `autocomplete` attribute.
     *
     * {@see Autocomplete} for predefined enum values.
     */
    public function autocomplete(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Autocomplete::class, Attribute::AUTOCOMPLETE);

        return $this->addAttribute(Attribute::AUTOCOMPLETE, $value);
    }

    /**
     * Sets the `enctype` attribute.
     *
     * @param string|UnitEnum|null $value MIME type for form submission ('application/x-www-form-urlencoded',
     * 'multipart/form-data', or 'text/plain'), or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `enctype` attribute.
     *
     * {@see Enctype} for predefined enum values.
     */
    public function enctype(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Enctype::class, 'enctype');

        return $this->addAttribute('enctype', $value);
    }

    /**
     * Sets the `method` attribute.
     *
     * @param string|UnitEnum|null $value HTTP method for form submission ('get', 'post', or 'dialog'), or `null` to
     * remove the attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `method` attribute.
     *
     * {@see Method} for predefined enum values.
     */
    public function method(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Method::class, 'method');

        return $this->addAttribute('method', $value);
    }

    /**
     * Sets the `novalidate` attribute.
     *
     * @param bool|null $value Whether to bypass form validation on submission, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `novalidate` attribute.
     */
    public function novalidate(bool|null $value): static
    {
        return $this->addAttribute('novalidate', $value);
    }

    /**
     * Returns the tag enumeration for the `<form>` element.
     *
     * @return Block Tag enumeration instance for `<form>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::FORM;
    }
}
