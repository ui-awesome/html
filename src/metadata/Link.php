<?php

declare(strict_types=1);

namespace uiawesome\html\metadata;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\{
    CanBeDisabled,
    HasAs,
    HasBlocking,
    HasCrossorigin,
    HasFetchpriority,
    HasHreflang,
    HasImageSizes,
    HasImageSrcSet,
    HasIntegrity,
    HasMedia,
    HasReferrerpolicy,
    HasRel,
    HasSizes,
};
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\element\BaseVoid;
use uiawesome\html\core\interop\MetadataVoid;
use UnitEnum;

/**
 * Renders the HTML `<link>` element for relationships to external resources.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/link
 * {@see BaseVoid} for the base implementation.
 */
final class Link extends BaseVoid
{
    use CanBeDisabled;
    use HasAs;
    use HasBlocking;
    use HasCrossorigin;
    use HasFetchpriority;
    use HasHreflang;
    use HasImageSizes;
    use HasImageSrcSet;
    use HasIntegrity;
    use HasMedia;
    use HasReferrerpolicy;
    use HasRel;
    use HasSizes;

    /**
     * Sets the `href` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value URL, path, or fragment, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `href` attribute.
     */
    public function href(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, ElementAttribute::HREF);

        return $this->addAttribute(ElementAttribute::HREF, $value);
    }

    /**
     * Sets the `type` attribute.
     *
     * Hints at the MIME type of the linked resource. Any MIME type is accepted; browsers treat the value as an
     * advisory hint and fetch the resource regardless.
     *
     * @param string|Stringable|UnitEnum|null $value MIME type of the linked resource, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `type` attribute.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/link#type
     */
    public function type(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, 'type');

        return $this->addAttribute('type', $value);
    }

    /**
     * Returns the tag enumeration for the `<link>` element.
     *
     * @return MetadataVoid Tag enumeration instance for `<link>`.
     *
     * {@see MetadataVoid} for valid metadata void tags.
     */
    #[Override]
    protected function getTag(): MetadataVoid
    {
        return MetadataVoid::LINK;
    }
}
