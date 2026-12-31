<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\form\values\SelectTag;

/**
 * Renders the HTML `<datalist>` element for predefined input suggestions.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/datalist
 * {@see BaseBlock} for the base implementation.
 */
final class Datalist extends BaseBlock
{
    /**
     * Appends an `<option>` element to the datalist.
     *
     * @param Option $option Option element instance.
     *
     * @return static New instance with the appended option.
     */
    public function option(Option $option): static
    {
        return $this->appendElement($option);
    }

    /**
     * Returns the tag enumeration for the `<datalist>` element.
     *
     * @return SelectTag Tag enumeration instance for `<datalist>`.
     */
    #[Override]
    protected function getTag(): SelectTag
    {
        return SelectTag::DATALIST;
    }
}
