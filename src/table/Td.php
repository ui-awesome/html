<?php

declare(strict_types=1);

namespace uiawesome\html\table;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Table;
use uiawesome\html\table\mixin\HasCellAttributes;

/**
 * Renders the HTML `<td>` element for table data cells.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/td
 * {@see BaseBlock} for the base implementation.
 */
final class Td extends BaseBlock
{
    use HasCellAttributes;

    /**
     * Returns the tag enumeration for the `<td>` element.
     *
     * @return Table Tag enumeration instance for `<td>`.
     *
     * {@see Table} for valid table tags.
     */
    #[Override]
    protected function getTag(): Table
    {
        return Table::TD;
    }
}
