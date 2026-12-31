<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\{CanBeDisabled, HasControlName, HasForm};
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<fieldset>` element for grouping related form controls.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/fieldset
 * {@see BaseBlock} for the base implementation.
 */
final class Fieldset extends BaseBlock
{
    use CanBeDisabled;
    use HasControlName;
    use HasForm;

    /**
     * Returns the tag enumeration for the `<fieldset>` element.
     *
     * @return Block Tag enumeration instance for `<fieldset>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::FIELDSET;
    }
}
