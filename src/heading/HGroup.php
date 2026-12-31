<?php

declare(strict_types=1);

namespace uiawesome\html\heading;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<hgroup>` element for grouped heading content.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/hgroup
 * {@see BaseBlock} for the base implementation.
 */
final class HGroup extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<hgroup>` element.
     *
     * @return Block Tag enumeration instance for `<hgroup>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::HGROUP;
    }
}
