<?php

declare(strict_types=1);

namespace uiawesome\html\table;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Table;

/**
 * Renders the HTML `<caption>` element for table captions.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/caption
 * {@see BaseBlock} for the base implementation.
 */
final class Caption extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<caption>` element.
     *
     * @return Table Tag enumeration instance for `<caption>`.
     *
     * {@see Table} for valid table tags.
     */
    #[Override]
    protected function getTag(): Table
    {
        return Table::CAPTION;
    }
}
