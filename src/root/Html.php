<?php

declare(strict_types=1);

namespace uiawesome\html\root;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Root;

/**
 * Renders the HTML `<html>` element as the document root.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/html
 * {@see BaseBlock} for the base implementation.
 */
final class Html extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<html>` element.
     *
     * @return Root Tag enumeration instance for `<html>`.
     *
     * {@see Root} for valid root-level tags.
     */
    #[Override]
    protected function getTag(): Root
    {
        return Root::HTML;
    }
}
