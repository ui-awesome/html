<?php

declare(strict_types=1);

namespace uiawesome\html\root;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<footer>` element for section or page footer content.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/footer
 * {@see BaseBlock} for the base implementation.
 */
final class Footer extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<footer>` element.
     *
     * @return Block Tag enumeration instance for `<footer>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::FOOTER;
    }
}
