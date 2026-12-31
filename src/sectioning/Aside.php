<?php

declare(strict_types=1);

namespace uiawesome\html\sectioning;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<aside>` element for tangentially related content.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/aside
 * {@see BaseBlock} for the base implementation.
 */
final class Aside extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<aside>` element.
     *
     * @return Block Tag enumeration instance for `<aside>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::ASIDE;
    }
}
