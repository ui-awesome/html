<?php

declare(strict_types=1);

namespace uiawesome\html\metadata;

use Override;
use uiawesome\html\core\attribute\{HasCharset, HasContent, HasHttpEquiv, HasMedia, HasName};
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\MetadataVoid;

/**
 * Renders the HTML `<meta>` element for document metadata.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/meta
 * {@see BaseVoid} for the base implementation.
 */
final class Meta extends BaseVoid
{
    use HasCharset;
    use HasContent;
    use HasHttpEquiv;
    use HasMedia;
    use HasName;

    /**
     * Returns the tag enumeration for the `<meta>` element.
     *
     * @return MetadataVoid Tag enumeration instance for `<meta>`.
     *
     * {@see MetadataVoid} for valid metadata void tags.
     */
    #[Override]
    protected function getTag(): MetadataVoid
    {
        return MetadataVoid::META;
    }
}
