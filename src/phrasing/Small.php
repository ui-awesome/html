<?php

declare(strict_types=1);

namespace uiawesome\html\phrasing;

use Override;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Renders the HTML `<small>` element for side comments and small print.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/small
 * {@see BaseInline} for the base implementation.
 */
final class Small extends BaseInline
{
    /**
     * Returns the tag enumeration for the `<small>` element.
     *
     * @return Inline Tag enumeration instance for `<small>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::SMALL;
    }
}
