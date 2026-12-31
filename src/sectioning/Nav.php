<?php

declare(strict_types=1);

namespace uiawesome\html\sectioning;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<nav>` element for navigation sections.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/nav
 * {@see BaseBlock} for the base implementation.
 */
final class Nav extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<nav>` element.
     *
     * @return Block Tag enumeration instance for `<nav>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::NAV;
    }
}
