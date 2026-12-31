<?php

declare(strict_types=1);

namespace uiawesome\html\embedded;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\{HasCrossorigin, HasDecoding, HasFetchpriority, HasReferrerpolicy, HasSrc};
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\Voids;
use uiawesome\html\embedded\mixin\{HasDimensions, HasLoading, HasSourceSet};
use UnitEnum;

/**
 * Renders the HTML `<img>` element for embedding images.
 *
 * Supports the experimental `elementtiming` attribute. Availability and behavior may vary across browsers.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/img
 * {@see BaseVoid} for the base implementation.
 */
final class Img extends BaseVoid
{
    use HasCrossorigin;
    use HasDecoding;
    use HasDimensions;
    use HasFetchpriority;
    use HasLoading;
    use HasReferrerpolicy;
    use HasSourceSet;
    use HasSrc;

    /**
     * Sets the `alt` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Alternative text for the element, or `null` to remove the
     * attribute.
     *
     * @return static New instance with the updated `alt` attribute.
     */
    public function alt(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(ElementAttribute::ALT, $value);
    }

    /**
     * Sets the `elementtiming` attribute.
     *
     * @param string|UnitEnum|null $value Element timing identifier, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `elementtiming` attribute.
     */
    public function elementtiming(string|UnitEnum|null $value): static
    {
        return $this->addAttribute('elementtiming', $value);
    }

    /**
     * Sets the `ismap` attribute.
     *
     * @param bool $value Whether the image is a server-side image map.
     *
     * @return static New instance with the updated `ismap` attribute.
     */
    public function ismap(bool $value): static
    {
        return $this->addAttribute('ismap', $value);
    }

    /**
     * Sets the `usemap` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Hash-name reference to a `map` element, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `usemap` attribute.
     */
    public function usemap(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, ElementAttribute::USEMAP);

        return $this->addAttribute(ElementAttribute::USEMAP, $value);
    }

    /**
     * Returns the tag enumeration for the `<img>` element.
     *
     * @return Voids Tag enumeration instance for `<img>`.
     *
     * {@see Voids} for valid void-level tags.
     */
    #[Override]
    protected function getTag(): Voids
    {
        return Voids::IMG;
    }
}
