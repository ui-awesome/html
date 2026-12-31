<?php

declare(strict_types=1);

namespace uiawesome\html\flow;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<main>` element for dominant document content.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/main
 * {@see BaseBlock} for the base implementation.
 */
final class Main extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<main>` element.
     *
     * @return Block Tag enumeration instance for `<main>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::MAIN;
    }
}
