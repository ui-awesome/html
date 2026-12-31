<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Stringable;
use uiawesome\html\helper\{Attributes, CSSClass};
use uiawesome\html\phrasing\Label;
use UnitEnum;

/**
 * Defines one value and label rendered by a checkbox or radio list.
 *
 * The item carries no name, id, or checked state: {@see AbstractChoiceList} derives them from the list and passes them
 * in on render.
 *
 * {@see CheckboxList} and {@see RadioList} for the lists rendering the items.
 */
final class ChoiceItem
{
    /**
     * Label text, encoded on render.
     */
    private string|Stringable $label = '';
    /**
     * Attributes applied to the item label.
     *
     * @var mixed[]
     */
    private array $labelAttributes = [];
    /**
     * Submitted value, or `null` to remove the attribute.
     */
    private bool|float|int|string|Stringable|UnitEnum|null $value = null;

    /**
     * Sets the item label.
     *
     * @param string|Stringable $value Label text, encoded on render.
     *
     * @return self New instance with the updated label.
     */
    public function label(string|Stringable $value): self
    {
        $new = clone $this;
        $new->label = $value;

        return $new;
    }

    /**
     * Sets attributes applied to the item label.
     *
     * Merges with the attributes already configured, so consecutive calls accumulate. `null` removes an attribute, also
     * one that the list gives to the labels of its items.
     *
     * @param mixed[] $values Label attributes indexed by attribute name.
     *
     * @return self New instance with the updated label attributes.
     */
    public function labelAttributes(array $values): self
    {
        $new = clone $this;
        $new->labelAttributes = [
            ...Attributes::merge($new->labelAttributes, $values),
            // A removal stays until the item renders, to take away the attribute that its list gives.
            ...array_filter($values, static fn(mixed $value): bool => $value === null),
        ];

        return $new;
    }

    /**
     * Adds a CSS class to the item label.
     *
     * @param string|Stringable|UnitEnum|null $value Class name, or `null` to remove the attribute.
     * @param bool $override Whether to replace the existing classes instead of merging them.
     *
     * @return self New instance with the updated label class.
     */
    public function labelClass(string|Stringable|UnitEnum|null $value, bool $override = false): self
    {
        $new = clone $this;
        CSSClass::add($new->labelAttributes, $value, $override);

        return $new;
    }

    /**
     * Renders the item using an atomic HTML checkbox or radio control.
     *
     * @param InputCheckbox|InputRadio $input Input element instance created by the list.
     * @param mixed[] $attributes Attributes applied to the item input.
     * @param string|null $id Item identifier shared by the input and its label, or `null` to omit both.
     * @param string|null $name Name applied to the item input, or `null` to omit the attribute.
     * @param array<mixed>|bool|float|int|string|Stringable|UnitEnum|null $checked Values determining the checked state,
     * or `null` to preserve input defaults when the list has no configured selection.
     * @param bool $enclosedByLabel Whether the input is wrapped inside its `<label>`.
     * @param mixed[] $labelAttributes Default attributes applied to the item label.
     *
     * @return string Rendered HTML for the item input and its label.
     */
    public function render(
        InputCheckbox|InputRadio $input,
        array $attributes,
        string|null $id,
        string|null $name,
        array|bool|float|int|string|Stringable|UnitEnum|null $checked,
        bool $enclosedByLabel,
        array $labelAttributes = [],
    ): string {
        $input = $input
            ->attributes($attributes)
            ->id($id)
            ->name($name)
            ->value($this->value);

        if ($checked !== null) {
            $input = $input->checked($checked);
        }

        $label = Label::tag()
            ->attributes(Attributes::merge($labelAttributes, $this->labelAttributes))
            ->for($id);

        return $enclosedByLabel
            ? $label->content($input, $this->label)->render()
            : $input->render() . "\n" . $label->content($this->label)->render();
    }

    /**
     * Creates a choice item.
     *
     * @return self New item instance.
     */
    public static function tag(): self
    {
        return new self();
    }

    /**
     * Sets the submitted item value.
     *
     * @param bool|float|int|string|Stringable|UnitEnum|null $value Submitted value, or `null` to remove the attribute.
     *
     * @return self New instance with the updated value.
     */
    public function value(bool|float|int|string|Stringable|UnitEnum|null $value): self
    {
        $new = clone $this;
        $new->value = $value;

        return $new;
    }
}
