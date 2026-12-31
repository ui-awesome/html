<?php

declare(strict_types=1);

namespace uiawesome\html\embedded;

use InvalidArgumentException;
use Override;
use uiawesome\html\core\attribute\{HasCrossorigin, HasSrc};
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;
use uiawesome\html\embedded\mixin\{HasDimensions, HasMediaPlayback};
use UnitEnum;

/**
 * Renders the HTML `<video>` element for embedding video content.
 *
 * Supports the experimental `disablepictureinpicture` and `disableremoteplayback` attributes. Availability and
 * behavior may vary across browsers.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/video
 * {@see BaseBlock} for the base implementation.
 */
final class Video extends BaseBlock
{
    use HasCrossorigin;
    use HasDimensions;
    use HasMediaPlayback;
    use HasSrc;

    /**
     * Sets the `disablepictureinpicture` attribute.
     *
     * @param bool $value Whether Picture-in-Picture controls and suggestions should be disabled.
     *
     * @return static New instance with the updated `disablepictureinpicture` attribute.
     */
    public function disablepictureinpicture(bool $value): static
    {
        return $this->addAttribute('disablepictureinpicture', $value);
    }

    /**
     * Sets the `playsinline` attribute.
     *
     * @param bool $value Whether video playback should stay inline instead of entering fullscreen.
     *
     * @return static New instance with the updated `playsinline` attribute.
     */
    public function playsinline(bool $value): static
    {
        return $this->addAttribute('playsinline', $value);
    }

    /**
     * Sets the `poster` attribute.
     *
     * @param string|UnitEnum|null $value Poster image URL, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `poster` attribute.
     */
    public function poster(string|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, 'poster');

        return $this->addAttribute('poster', $value);
    }

    /**
     * Returns the tag enumeration for the `<video>` element.
     *
     * @return Block Tag enumeration instance for `<video>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::VIDEO;
    }
}
