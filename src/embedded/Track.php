<?php

declare(strict_types=1);

namespace uiawesome\html\embedded;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\HasSrc;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\Voids;
use uiawesome\html\embedded\values\Kind;
use UnitEnum;

/**
 * Renders the HTML `<track>` element for timed text tracks in media.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/track
 * {@see BaseVoid} for the base implementation.
 */
final class Track extends BaseVoid
{
    use HasSrc;

    /**
     * Sets the `default` attribute.
     *
     * @param bool|null $value Default state. Use `true` to enable, `false` to disable, or `null` to remove the
     * attribute.
     *
     * @return static New instance with the updated `default` attribute.
     */
    public function default(bool|null $value): static
    {
        return $this->addAttribute(ElementAttribute::DEFAULT, $value);
    }

    /**
     * Sets the `kind` attribute.
     *
     * @param string|UnitEnum|null $value Track kind ('subtitles', 'captions', 'descriptions', 'chapters', or
     * 'metadata'), or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `kind` attribute.
     *
     * {@see Kind} for predefined enum values.
     */
    public function kind(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Kind::class, ElementAttribute::KIND);

        return $this->addAttribute(ElementAttribute::KIND, $value);
    }

    /**
     * Sets the `label` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Title of the track in the browser menus, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is empty.
     *
     * @return static New instance with the updated `label` attribute.
     */
    public function label(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_EMPTY, ElementAttribute::LABEL);

        return $this->addAttribute(ElementAttribute::LABEL, $value);
    }

    /**
     * Sets the `srclang` attribute.
     *
     * @param string|UnitEnum|null $value BCP 47 language tag, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not a BCP 47 language tag.
     *
     * @return static New instance with the updated `srclang` attribute.
     */
    public function srclang(string|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::LANGUAGE_TAG, ElementAttribute::SRCLANG);

        return $this->addAttribute(ElementAttribute::SRCLANG, $value);
    }

    /**
     * Returns the tag enumeration for the `<track>` element.
     *
     * @return Voids Tag enumeration instance for `<track>`.
     *
     * {@see Voids} for valid void-level tags.
     */
    #[Override]
    protected function getTag(): Voids
    {
        return Voids::TRACK;
    }
}
