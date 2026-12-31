<?php

declare(strict_types=1);

namespace uiawesome\html\table;

use Override;
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\Voids;
use uiawesome\html\table\mixin\HasSpan;

/**
 * Renders the HTML `<col>` element for table column definitions.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/col
 * {@see BaseVoid} for the base implementation.
 */
final class Col extends BaseVoid
{
    use HasSpan;

    /**
     * Returns the tag enumeration for the `<col>` element.
     *
     * @return Voids Tag enumeration instance for `<col>`.
     *
     * {@see Voids} for valid void-level tags.
     */
    #[Override]
    protected function getTag(): Voids
    {
        return Voids::COL;
    }
}
