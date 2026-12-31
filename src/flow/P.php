<?php

declare(strict_types=1);

namespace uiawesome\html\flow;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<p>` element for paragraphs.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/p
 * {@see BaseBlock} for the base implementation.
 */
final class P extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<p>` element.
     *
     * @return Block Tag enumeration instance for `<p>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::P;
    }
}
