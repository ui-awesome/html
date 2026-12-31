<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\{CanBeDisabled, HasLabel};
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\form\mixin\HasSelectableChildren;
use uiawesome\html\form\values\SelectTag;

/**
 * Renders the HTML `<optgroup>` element for grouping options.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/optgroup
 * {@see BaseBlock} for the base implementation.
 */
final class Optgroup extends BaseBlock
{
    use CanBeDisabled;
    use HasLabel;
    use HasSelectableChildren;

    /**
     * Normalized values selected by the parent select.
     *
     * @var string[]|null
     */
    private array|null $selectedValues = null;

    /**
     * Returns the content with every appended option rendered in place.
     *
     * Options are rendered on access, so the selection received from the parent select is applied to the current option
     * instances.
     *
     * @return string Content with the appended options rendered in place.
     */
    #[Override]
    public function getContent(): string
    {
        return $this->renderChildren($this->selectedValues);
    }

    /**
     * Appends an `<option>` element to the option group.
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
     * Appends multiple `<option>` elements to the option group.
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
     * Sets the normalized selected values received from the parent select.
     *
     * @param string[] $values Normalized selected values.
     *
     * @return static New instance with the updated selected values.
     */
    public function selectedValues(array $values): static
    {
        $new = clone $this;
        $new->selectedValues = $values;

        return $new;
    }

    /**
     * Returns the tag enumeration for the `<optgroup>` element.
     *
     * @return SelectTag Tag enumeration instance for `<optgroup>`.
     */
    #[Override]
    protected function getTag(): SelectTag
    {
        return SelectTag::OPTGROUP;
    }
}
