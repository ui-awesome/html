<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\{CanBeDisabled, HasControlName, HasForm};
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\values\{Attribute, ElementAttribute};
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\core\contracts\form\{FormControlInterface, MultiValueInterface};
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;
use uiawesome\html\form\mixin\{CanBeMultiple, CanBeRequired, HasAutocomplete, HasSelectableChildren, HasSize};
use uiawesome\html\helper\Enum;
use UnitEnum;

use function count;
use function implode;
use function is_array;

/**
 * Renders the HTML `<select>` element for choosing one or more options.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/select
 * {@see BaseBlock} for the base implementation.
 */
final class Select extends BaseBlock implements FormControlInterface, MultiValueInterface, ValueInterface
{
    use CanBeDisabled;
    use CanBeMultiple;
    use CanBeRequired;
    use HasAutocomplete;
    use HasControlName;
    use HasForm;
    use HasSelectableChildren;
    use HasSize;

    /**
     * Selected value or values.
     *
     * @var array<mixed>|bool|float|int|string|Stringable|UnitEnum|null
     */
    private array|bool|float|int|string|Stringable|UnitEnum|null $value = null;
    /**
     * Whether {@see value()} was called, distinguishing an unset selection from a `null` selection.
     */
    private bool $valueConfigured = false;

    /**
     * Returns the content with every appended option and option group rendered in place.
     *
     * Children are rendered on access, so the value configured through {@see value()} is applied to the current
     * option instances.
     *
     * @return string Content with the appended children rendered in place.
     */
    #[Override]
    public function getContent(): string
    {
        return $this->renderChildren($this->selectedValues());
    }

    /**
     * Appends an `<optgroup>` element to the select.
     *
     * @param Optgroup $optgroup Optgroup element instance.
     *
     * @return static New instance with the appended optgroup.
     */
    public function optgroup(Optgroup $optgroup): static
    {
        return $this->appendChildren($optgroup);
    }

    /**
     * Appends an `<option>` element to the select.
     *
     * @param Option $option Option element instance.
     *
     * @return static New instance with the appended option.
     */
    public function option(Option $option): static
    {
        return $this->appendChildren($option);
    }

    /**
     * Appends multiple `<option>` elements to the select.
     *
     * @param Option ...$options Option element instances.
     *
     * @return static New instance with the appended options.
     */
    public function options(Option ...$options): static
    {
        return $this->appendChildren(...$options);
    }

    /**
     * Sets the value or values used to select child options.
     *
     * The selected value is rendering state and is never serialized as a `value` attribute on the `<select>`.
     *
     * @param array<mixed>|bool|float|int|string|Stringable|UnitEnum|null $value Selected value or values. Must be an
     * `array` or `null` when `multiple` is `true`, and must not hold more than one value otherwise; the constraint is
     * enforced on render.
     *
     * @return static New instance with the updated selected value.
     */
    #[Override]
    public function value(array|bool|float|int|string|Stringable|UnitEnum|null $value): static
    {
        $new = clone $this;
        $new->value = $value;
        $new->valueConfigured = true;

        return $new;
    }

    /**
     * Returns the tag enumeration for the `<select>` element.
     *
     * @return Block Tag enumeration instance for `<select>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::SELECT;
    }

    /**
     * Validates the selected value and renders the `<select>` element.
     *
     * @throws InvalidArgumentException if the selected value does not match the `multiple` attribute.
     *
     * @return string Rendered HTML for the `<select>` element.
     */
    #[Override]
    protected function run(): string
    {
        if ($this->isBeginExecuted() === false) {
            $this->validateValue();
        }

        return parent::run();
    }

    /**
     * Returns the normalized selected values, or `null` when no selection was configured.
     *
     * @return string[]|null Normalized selected values.
     */
    private function selectedValues(): array|null
    {
        if ($this->valueConfigured === false) {
            return null;
        }

        if ($this->value === null) {
            return [];
        }

        return Enum::normalizeStringArray(is_array($this->value) ? $this->value : [$this->value]);
    }

    /**
     * Validates the selected value against the `multiple` attribute.
     *
     * A `multiple` select carries an array of values, while a single select carries at most one, since the browser
     * submits only one value and would discard the rest.
     *
     * @throws InvalidArgumentException if the selected value does not match the `multiple` attribute.
     */
    private function validateValue(): void
    {
        if ($this->value === null) {
            return;
        }

        $isMultiple = $this->getAttribute(Attribute::MULTIPLE) === true;

        $isArray = is_array($this->value);

        if ($isMultiple && $isArray === false) {
            throw new InvalidArgumentException(
                Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                    Enum::normalizeStringValue($this->value),
                    ElementAttribute::VALUE->value,
                    'array when "multiple" is true',
                ),
            );
        }

        if ($isMultiple === false && $isArray && count($this->value) > 1) {
            throw new InvalidArgumentException(
                Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                    implode(', ', Enum::normalizeStringArray($this->value)),
                    ElementAttribute::VALUE->value,
                    'single value unless "multiple" is true',
                ),
            );
        }
    }
}
