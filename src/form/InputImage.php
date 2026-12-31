<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use Stringable;
use uiawesome\html\core\attribute\HasSrc;
use uiawesome\html\core\attribute\values\{ElementAttribute, Type};
use uiawesome\html\embedded\mixin\HasDimensions;
use uiawesome\html\form\mixin\HasFormSubmission;
use UnitEnum;

/**
 * Renders the HTML `<input type="image">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/image
 */
final class InputImage extends AbstractInput
{
    use HasDimensions;
    use HasFormSubmission;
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
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::IMAGE}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::IMAGE;
    }
}
