<?php

declare(strict_types=1);

namespace uiawesome\html\flow;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<pre>` element for preformatted text.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/pre
 * {@see BaseBlock} for the base implementation.
 */
final class Pre extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<pre>` element.
     *
     * @return Block Tag enumeration instance for `<pre>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::PRE;
    }
}
