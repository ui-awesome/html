<?php

declare(strict_types=1);

namespace uiawesome\html\phrasing;

use Override;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Renders the HTML `<em>` element for stress emphasis.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/em
 * {@see BaseInline} for the base implementation.
 */
final class Em extends BaseInline
{
    /**
     * Returns the tag enumeration for the `<em>` element.
     *
     * @return Inline Tag enumeration instance for `<em>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::EM;
    }
}
