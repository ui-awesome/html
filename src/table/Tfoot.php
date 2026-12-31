<?php

declare(strict_types=1);

namespace uiawesome\html\table;

use Override;
use Stringable;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Table;

/**
 * Renders the HTML `<tfoot>` element for table footer row groups.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/tfoot
 * {@see BaseBlock} for the base implementation.
 */
final class Tfoot extends BaseBlock
{
    /**
     * Appends a `<tr>` element with `<td>` cells for each value.
     *
     * @param string|Stringable ...$cells Content for each `<td>` cell.
     *
     * @return static New instance with the appended footer row.
     */
    public function row(string|Stringable ...$cells): static
    {
        return $this->tr(Tr::tag()->cells(...$cells));
    }

    /**
     * Appends multiple `<tr>` elements with `<td>` cells.
     *
     * @param array<array-key, string|Stringable> ...$rows Arrays of cell content for each row.
     *
     * @return static New instance with the appended footer rows.
     */
    public function rows(array ...$rows): static
    {
        $tfoot = $this;

        foreach ($rows as $row) {
            $tfoot = $tfoot->row(...$row);
        }

        return $tfoot;
    }

    /**
     * Appends a `<tr>` element to the table footer.
     *
     * @param Tr $tr Table row element instance.
     *
     * @return static New instance with the appended table row.
     */
    public function tr(Tr $tr): static
    {
        return $this->appendElement($tr);
    }

    /**
     * Returns the tag enumeration for the `<tfoot>` element.
     *
     * @return Table Tag enumeration instance for `<tfoot>`.
     *
     * {@see Table} for valid table tags.
     */
    #[Override]
    protected function getTag(): Table
    {
        return Table::TFOOT;
    }
}
