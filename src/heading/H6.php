<?php

declare(strict_types=1);

namespace uiawesome\html\heading;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<h6>` element for lowest-level section headings.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/Heading_Elements
 * {@see BaseBlock} for the base implementation.
 */
final class H6 extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<h6>` element.
     *
     * @return Block Tag enumeration instance for `<h6>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::H6;
    }
}
