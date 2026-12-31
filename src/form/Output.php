<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\{HasControlName, HasFor, HasForm};
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;

/**
 * Renders the HTML `<output>` element for calculation and action results.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/output
 * {@see BaseInline} for the base implementation.
 */
final class Output extends BaseInline
{
    use HasControlName;
    use HasFor;
    use HasForm;

    /**
     * Returns the tag enumeration for the `<output>` element.
     *
     * @return Inline Tag enumeration instance for `<output>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::OUTPUT;
    }
}
