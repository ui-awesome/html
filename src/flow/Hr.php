<?php

declare(strict_types=1);

namespace uiawesome\html\flow;

use Override;
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\Voids;

/**
 * Renders the HTML `<hr>` element for thematic breaks.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/hr
 * {@see BaseVoid} for the base implementation.
 */
final class Hr extends BaseVoid
{
    /**
     * Returns the tag enumeration for the `<hr>` element.
     *
     * @return Voids Tag enumeration instance for `<hr>`.
     *
     * {@see Voids} for valid void-level tags.
     */
    #[Override]
    protected function getTag(): Voids
    {
        return Voids::HR;
    }
}
