<?php

declare(strict_types=1);

namespace uiawesome\html\heading;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<h4>` element for fourth-level section headings.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/Heading_Elements
 * {@see BaseBlock} for the base implementation.
 */
final class H4 extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<h4>` element.
     *
     * @return Block Tag enumeration instance for `<h4>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::H4;
    }
}
