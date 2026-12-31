<?php

declare(strict_types=1);

namespace uiawesome\html\metadata;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\MetadataBlock;

/**
 * Renders the HTML `<noscript>` element for fallback content when scripting is unavailable.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/noscript
 * {@see BaseBlock} for the base implementation.
 */
final class NoScript extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<noscript>` element.
     *
     * @return MetadataBlock Tag enumeration instance for `<noscript>`.
     *
     * {@see MetadataBlock} for valid metadata block-level tags.
     */
    #[Override]
    protected function getTag(): MetadataBlock
    {
        return MetadataBlock::NOSCRIPT;
    }
}
