<?php

declare(strict_types=1);

namespace uiawesome\html\phrasing;

use Override;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Renders the HTML `<strong>` element for text of strong importance.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/strong
 * {@see BaseInline} for the base implementation.
 */
final class Strong extends BaseInline
{
    /**
     * Returns the tag enumeration for the `<strong>` element.
     *
     * @return Inline Tag enumeration instance for `<strong>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::STRONG;
    }
}
