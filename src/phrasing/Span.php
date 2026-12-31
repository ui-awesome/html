<?php

declare(strict_types=1);

namespace uiawesome\html\phrasing;

use Override;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Renders the HTML `<span>` element for generic inline content.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/span
 * {@see BaseInline} for the base implementation.
 */
final class Span extends BaseInline
{
    /**
     * Returns the tag enumeration for the `<span>` element.
     *
     * @return Inline Tag enumeration instance for `<span>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::SPAN;
    }
}
