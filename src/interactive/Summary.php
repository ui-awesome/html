<?php

declare(strict_types=1);

namespace uiawesome\html\interactive;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<summary>` element for disclosure summaries.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/summary
 * {@see BaseBlock} for the base implementation.
 */
final class Summary extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<summary>` element.
     *
     * @return Block Tag enumeration instance for `<summary>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::SUMMARY;
    }
}
