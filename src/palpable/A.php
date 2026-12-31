<?php

declare(strict_types=1);

namespace uiawesome\html\palpable;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\{HasDownload, HasHreflang, HasPing, HasReferrerpolicy, HasRel, HasTarget};
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;
use UnitEnum;

/**
 * Renders the HTML `<a>` element for hyperlinks.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/a
 * {@see BaseInline} for the base implementation.
 */
final class A extends BaseInline
{
    use HasDownload;
    use HasHreflang;
    use HasPing;
    use HasReferrerpolicy;
    use HasRel;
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
     * Sets the `type` attribute.
     *
     * Hints at the MIME type of the linked URL. Any MIME type is accepted; the value is purely informative and
     * carries no built-in browser behavior.
     *
     * @param string|Stringable|UnitEnum|null $value MIME type of the linked URL, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `type` attribute.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/a#type
     */
    public function type(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, 'type');

        return $this->addAttribute('type', $value);
    }

    /**
     * Returns the tag enumeration for the `<a>` element.
     *
     * @return Inline Tag enumeration instance for `<a>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::A;
    }
}
