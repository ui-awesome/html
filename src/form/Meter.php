<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;
use uiawesome\html\form\mixin\HasNumericRange;
use UnitEnum;

/**
 * Renders the HTML `<meter>` element for scalar measurements within a known range, such as disk usage or the relevance
 * of a search result.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/meter
 * {@see BaseInline} for the base implementation.
 */
final class Meter extends BaseInline implements ValueInterface
{
    use HasNumericRange;

    /**
     * Sets the `high` attribute.
     *
     * @param float|int|string|null $value Lower numeric bound of the high end of the measured range, or `null` to
     * remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not a number.
     *
     * @return static New instance with the updated `high` attribute.
     */
    public function high(float|int|string|null $value): static
    {
        AttributeValidator::number($value, 'high');

        return $this->addAttribute('high', $value);
    }

    /**
     * Sets the `low` attribute.
     *
     * @param float|int|string|null $value Upper numeric bound of the low end of the measured range, or `null` to remove
     * the attribute.
     *
     * @throws InvalidArgumentException If the value is not a number.
     *
     * @return static New instance with the updated `low` attribute.
     */
    public function low(float|int|string|null $value): static
    {
        AttributeValidator::number($value, 'low');

        return $this->addAttribute('low', $value);
    }

    /**
     * Sets the `optimum` attribute.
     *
     * @param float|int|string|null $value Optimal numeric value, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not a number.
     *
     * @return static New instance with the updated `optimum` attribute.
     */
    public function optimum(float|int|string|null $value): static
    {
        AttributeValidator::number($value, 'optimum');

        return $this->addAttribute('optimum', $value);
    }

    /**
     * Sets the `value` attribute.
     *
     * @param bool|float|int|string|Stringable|UnitEnum|null $value Measured value, or `null` to remove the
     * attribute. A `bool` is never valid.
     *
     * @throws InvalidArgumentException If the value is not a number.
     *
     * @return static New instance with the updated `value` attribute.
     */
    #[Override]
    public function value(bool|float|int|string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::number($value, ElementAttribute::VALUE);

        return $this->addAttribute(ElementAttribute::VALUE, $value);
    }

    /**
     * Returns the tag enumeration for the `<meter>` element.
     *
     * @return Inline Tag enumeration instance for `<meter>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::METER;
    }
}
