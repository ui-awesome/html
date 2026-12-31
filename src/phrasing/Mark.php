<?php

declare(strict_types=1);

namespace uiawesome\html\phrasing;

use Override;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Renders the HTML `<mark>` element for highlighted reference text.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/mark
 * {@see BaseInline} for the base implementation.
 */
final class Mark extends BaseInline
{
    /**
     * Returns the tag enumeration for the `<mark>` element.
     *
     * @return Inline Tag enumeration instance for `<mark>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::MARK;
    }
}
