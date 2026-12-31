<?php

declare(strict_types=1);

namespace uiawesome\html\embedded;

use InvalidArgumentException;
use Override;
use uiawesome\html\core\attribute\{HasMedia, HasSrc};
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\Voids;
use uiawesome\html\embedded\mixin\{HasDimensions, HasSourceSet};
use UnitEnum;

/**
 * Renders the HTML `<source>` element for media and responsive image sources.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/source
 * {@see BaseVoid} for the base implementation.
 */
final class Source extends BaseVoid
{
    use HasDimensions;
    use HasMedia;
    use HasSourceSet;
    use HasSrc;

    /**
     * Sets the `type` attribute.
     *
     * @param string|UnitEnum|null $value Resource MIME type, optionally including a codecs parameter, or `null` to
     * remove the attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `type` attribute.
     */
    public function type(string|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, 'type');

        return $this->addAttribute('type', $value);
    }

    /**
     * Returns the tag enumeration for the `<source>` element.
     *
     * @return Voids Tag enumeration instance for `<source>`.
     *
     * {@see Voids} for valid void-level tags.
     */
    #[Override]
    protected function getTag(): Voids
    {
        return Voids::SOURCE;
    }
}
