<?php

declare(strict_types=1);

namespace uiawesome\html\phrasing;

use Override;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Renders the HTML `<i>` element for alternate voice or idiomatic text.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/i
 * {@see BaseInline} for the base implementation.
 */
final class I extends BaseInline
{
    /**
     * Returns the tag enumeration for the `<i>` element.
     *
     * @return Inline Tag enumeration instance for `<i>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::I;
    }
}
