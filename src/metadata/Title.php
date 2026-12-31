<?php

declare(strict_types=1);

namespace uiawesome\html\metadata;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\MetadataBlock;

/**
 * Renders the HTML `<title>` element for the document title.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/title
 * {@see BaseBlock} for the base implementation.
 */
final class Title extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<title>` element.
     *
     * @return MetadataBlock Tag enumeration instance for `<title>`.
     *
     * {@see MetadataBlock} for valid metadata block-level tags.
     */
    #[Override]
    protected function getTag(): MetadataBlock
    {
        return MetadataBlock::TITLE;
    }
}
