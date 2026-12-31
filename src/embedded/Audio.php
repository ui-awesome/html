<?php

declare(strict_types=1);

namespace uiawesome\html\embedded;

use Override;
use uiawesome\html\core\attribute\{HasCrossorigin, HasSrc};
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;
use uiawesome\html\embedded\mixin\HasMediaPlayback;

/**
 * Renders the HTML `<audio>` element for embedding audio content.
 *
 * Supports the experimental `disableremoteplayback` attribute. Availability and behavior may vary across browsers.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/audio
 * {@see BaseBlock} for the base implementation.
 */
final class Audio extends BaseBlock
{
    use HasCrossorigin;
    use HasMediaPlayback;
    use HasSrc;

    /**
     * Returns the tag enumeration for the `<audio>` element.
     *
     * @return Block Tag enumeration instance for `<audio>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::AUDIO;
    }
}
