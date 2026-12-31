<?php

declare(strict_types=1);

namespace uiawesome\html\metadata;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\{HasBlocking, HasMedia};
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\MetadataBlock;
use UnitEnum;

/**
 * Renders the HTML `<style>` element for embedded CSS rules.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/style
 * {@see BaseBlock} for the base implementation.
 */
final class Style extends BaseBlock
{
    use HasBlocking;
    use HasMedia;

    /**
     * Sets the `type` attribute.
     *
     * Only `text/css` is recommended; the attribute may be omitted entirely. Declaring any other value is obsolete
     * rather than invalid, and makes the browser skip the stylesheet.
     *
     * @param string|Stringable|UnitEnum|null $value MIME type of the embedded stylesheet, or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `type` attribute.
     *
     * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/style#type
     */
    public function type(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, 'type');

        return $this->addAttribute('type', $value);
    }

    /**
     * Returns the tag enumeration for the `<style>` element.
     *
     * @return MetadataBlock Tag enumeration instance for `<style>`.
     *
     * {@see MetadataBlock} for valid metadata block-level tags.
     */
    #[Override]
    protected function getTag(): MetadataBlock
    {
        return MetadataBlock::STYLE;
    }
}
