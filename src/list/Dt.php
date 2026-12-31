<?php

declare(strict_types=1);

namespace uiawesome\html\list;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Lists;

/**
 * Renders the HTML `<dt>` element for description terms.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/dt
 * {@see BaseBlock} for the base implementation.
 */
final class Dt extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<dt>` element.
     *
     * @return Lists Tag enumeration instance for `<dt>`.
     *
     * {@see Lists} for valid list-level tags.
     */
    #[Override]
    protected function getTag(): Lists
    {
        return Lists::DT;
    }
}
