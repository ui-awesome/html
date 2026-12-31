<?php

declare(strict_types=1);

namespace uiawesome\html\root;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Root;

/**
 * Renders the HTML `<head>` element for document metadata.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/head
 * {@see BaseBlock} for the base implementation.
 */
final class Head extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<head>` element.
     *
     * @return Root Tag enumeration instance for `<head>`.
     *
     * {@see Root} for valid root-level tags.
     */
    #[Override]
    protected function getTag(): Root
    {
        return Root::HEAD;
    }
}
