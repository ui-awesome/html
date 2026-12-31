<?php

declare(strict_types=1);

namespace uiawesome\html\list;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Lists;

/**
 * Renders the HTML `<dd>` element for description details.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/dd
 * {@see BaseBlock} for the base implementation.
 */
final class Dd extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<dd>` element.
     *
     * @return Lists Tag enumeration instance for `<dd>`.
     *
     * {@see Lists} for valid list-level tags.
     */
    #[Override]
    protected function getTag(): Lists
    {
        return Lists::DD;
    }
}
