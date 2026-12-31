<?php

declare(strict_types=1);

namespace uiawesome\html\root;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<header>` element for section or page header content.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/header
 * {@see BaseBlock} for the base implementation.
 */
final class Header extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<header>` element.
     *
     * @return Block Tag enumeration instance for `<header>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::HEADER;
    }
}
