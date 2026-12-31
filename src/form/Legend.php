<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<legend>` element for captions in a `<fieldset>`.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/legend
 * {@see BaseBlock} for the base implementation.
 */
final class Legend extends BaseBlock
{
    /**
     * Returns the tag enumeration for the `<legend>` element.
     *
     * @return Block Tag enumeration instance for `<legend>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::LEGEND;
    }
}
