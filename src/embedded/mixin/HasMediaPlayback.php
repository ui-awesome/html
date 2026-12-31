<?php

declare(strict_types=1);

namespace uiawesome\html\embedded\mixin;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\embedded\values\{Controlslist, Preload};
use UnitEnum;

/**
 * Provides an immutable API for the playback attributes that `<audio>` and `<video>` share.
 *
 * @mixin HasAttributes
 *
 * @see https://html.spec.whatwg.org/multipage/media.html#media-elements
 */
trait HasMediaPlayback
{
    /**
     * Sets the `autoplay` attribute.
     *
     * @param bool $value Whether media should automatically begin playback when it can.
     *
     * @return static New instance with the updated `autoplay` attribute.
     */
    public function autoplay(bool $value): static
    {
        return $this->addAttribute(ElementAttribute::AUTOPLAY, $value);
    }

    /**
     * Sets the `controls` attribute.
     *
     * @param bool $value Whether browser playback controls should be displayed.
     *
     * @return static New instance with the updated `controls` attribute.
     */
    public function controls(bool $value): static
    {
        return $this->addAttribute(ElementAttribute::CONTROLS, $value);
    }

    /**
     * Sets the `controlslist` attribute.
     *
     * @param string|UnitEnum|null $value Controls list token(s), or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `controlslist` attribute.
     *
     * {@see Controlslist} for predefined enum values.
     */
    public function controlslist(string|UnitEnum|null $value): static
    {
        AttributeValidator::keywords($value, Controlslist::class, ElementAttribute::CONTROLSLIST);

        return $this->addAttribute(ElementAttribute::CONTROLSLIST, $value);
    }

    /**
     * Sets the `disableremoteplayback` attribute.
     *
     * @param bool $value Whether remote playback should be disabled.
     *
     * @return static New instance with the updated `disableremoteplayback` attribute.
     */
    public function disableremoteplayback(bool $value): static
    {
        return $this->addAttribute(ElementAttribute::DISABLEREMOTEPLAYBACK, $value);
    }

    /**
     * Sets the `loop` attribute.
     *
     * @param bool $value Whether media should restart automatically when playback reaches the end.
     *
     * @return static New instance with the updated `loop` attribute.
     */
    public function loop(bool $value): static
    {
        return $this->addAttribute(ElementAttribute::LOOP, $value);
    }

    /**
     * Sets the `muted` attribute.
     *
     * @param bool $value Whether media output should be initially muted.
     *
     * @return static New instance with the updated `muted` attribute.
     */
    public function muted(bool $value): static
    {
        return $this->addAttribute(ElementAttribute::MUTED, $value);
    }

    /**
     * Sets the `preload` attribute.
     *
     * @param string|UnitEnum|null $value Preload hint ('none', 'metadata', or 'auto'), or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `preload` attribute.
     *
     * {@see Preload} for predefined enum values.
     */
    public function preload(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Preload::class, ElementAttribute::PRELOAD);

        return $this->addAttribute(ElementAttribute::PRELOAD, $value);
    }
}
