<?php

declare(strict_types=1);

namespace uiawesome\html\table;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Table;
use uiawesome\html\table\mixin\HasSpan;

/**
 * Renders the HTML `<colgroup>` element for table column groups.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/colgroup
 * {@see BaseBlock} for the base implementation.
 */
final class Colgroup extends BaseBlock
{
    use HasSpan;

    /**
     * Appends a `<col>` element to the column group.
     *
     * @param Col $col Table column element instance.
     *
     * @return static New instance with the appended table column.
     */
    public function col(Col $col): static
    {
        return $this->appendElement($col);
    }

    /**
     * Appends multiple `<col>` elements to the column group.
     *
     * @param Col ...$cols Table column element instances.
     *
     * @return static New instance with the appended table columns.
     */
    public function cols(Col ...$cols): static
    {
        $colgroup = $this;

        foreach ($cols as $col) {
            $colgroup = $colgroup->col($col);
        }

        return $colgroup;
    }

    /**
     * Returns the tag enumeration for the `<colgroup>` element.
     *
     * @return Table Tag enumeration instance for `<colgroup>`.
     *
     * {@see Table} for valid table tags.
     */
    #[Override]
    protected function getTag(): Table
    {
        return Table::COLGROUP;
    }
}
