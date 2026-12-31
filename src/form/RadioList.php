<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;

/**
 * Renders a list of `<input type="radio">` controls sharing one name.
 *
 * Every item input keeps the plain list name so the browser submits a single value.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/radio
 * {@see AbstractChoiceList} for the base implementation.
 */
final class RadioList extends AbstractChoiceList
{
    /**
     * Creates the atomic input used for each item.
     *
     * @return InputRadio Radio input element instance.
     */
    #[Override]
    protected function createInput(): InputRadio
    {
        return InputRadio::tag();
    }

    /**
     * Returns whether item names use array notation.
     *
     * @return false Always `false`, so every item input keeps the plain list name.
     */
    #[Override]
    protected function usesArrayName(): false
    {
        return false;
    }
}
