<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Attribute, ElementAttribute};
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;
use UnitEnum;

/**
 * Renders the HTML `<progress>` element as a progress indicator.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/progress
 * {@see BaseInline} for the base implementation.
 */
final class Progress extends BaseInline implements ValueInterface
{
    /**
     * Sets the `max` attribute.
     *
     * @param float|int|string|Stringable|UnitEnum|null $value Maximum value, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not a number '> 0'.
     *
     * @return static New instance with the updated `max` attribute.
     */
    public function max(float|int|string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::number($value, Attribute::MAX, 0, true);

        return $this->addAttribute(Attribute::MAX, $value);
    }

    /**
     * Sets the `value` attribute.
     *
     * @param bool|float|int|string|Stringable|UnitEnum|null $value Completed amount, or `null` to remove the
     * attribute. A `bool` is never valid.
     *
     * @throws InvalidArgumentException If the value is not a number '>= 0'.
     *
     * @return static New instance with the updated `value` attribute.
     */
    #[Override]
    public function value(bool|float|int|string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::number($value, ElementAttribute::VALUE, 0);

        return $this->addAttribute(ElementAttribute::VALUE, $value);
    }

    /**
     * Returns the tag enumeration for the `<progress>` element.
     *
     * @return Inline Tag enumeration instance for `<progress>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::PROGRESS;
    }
}
