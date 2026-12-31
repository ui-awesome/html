<?php

declare(strict_types=1);

namespace uiawesome\html\phrasing;

use Override;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Renders the HTML `<code>` element for inline code fragments.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/code
 * {@see BaseInline} for the base implementation.
 */
final class Code extends BaseInline
{
    /**
     * Returns the tag enumeration for the `<code>` element.
     *
     * @return Inline Tag enumeration instance for `<code>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::CODE;
    }
}
