<?php

declare(strict_types=1);

namespace uiawesome\html\sectioning;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<article>` element for self-contained content.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/article
 * {@see BaseBlock} for the base implementation.
 */
final class Article extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<article>` element.
     *
     * @return Block Tag enumeration instance for `<article>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::ARTICLE;
    }
}
