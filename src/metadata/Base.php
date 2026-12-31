<?php

declare(strict_types=1);

namespace uiawesome\html\metadata;

use Override;
use Stringable;
use uiawesome\html\core\attribute\HasTarget;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\MetadataVoid;
use UnitEnum;

/**
 * Renders the HTML `<base>` element for the document base URL and default navigation target.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/base
 * {@see BaseVoid} for the base implementation.
 */
final class Base extends BaseVoid
{
    use HasTarget;

    /**
     * Sets the `href` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value URL, path, or fragment, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `href` attribute.
     */
    public function href(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(ElementAttribute::HREF, $value);
    }

    /**
     * Returns the tag enumeration for the `<base>` element.
     *
     * @return MetadataVoid Tag enumeration instance for `<base>`.
     *
     * {@see MetadataVoid} for valid metadata void tags.
     */
    #[Override]
    protected function getTag(): MetadataVoid
    {
        return MetadataVoid::BASE;
    }
}
