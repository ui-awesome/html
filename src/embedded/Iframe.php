<?php

declare(strict_types=1);

namespace uiawesome\html\embedded;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\{HasReferrerpolicy, HasSrc};
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;
use uiawesome\html\embedded\mixin\{HasDimensions, HasLoading};
use uiawesome\html\embedded\values\Sandbox;
use UnitEnum;

/**
 * Renders the HTML `<iframe>` element for embedding a nested browsing context.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/iframe
 * {@see BaseBlock} for the base implementation.
 */
final class Iframe extends BaseBlock
{
    use HasDimensions;
    use HasLoading;
    use HasReferrerpolicy;
    use HasSrc;

    /**
     * Sets the `allow` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Permissions Policy applied to the embedded content, or `null` to
     * remove the attribute.
     *
     * @return static New instance with the updated `allow` attribute.
     */
    public function allow(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute('allow', $value);
    }

    /**
     * Sets the `allowfullscreen` attribute.
     *
     * @param bool $value Whether the embedded content can activate fullscreen mode.
     *
     * @return static New instance with the updated `allowfullscreen` attribute.
     */
    public function allowfullscreen(bool $value): static
    {
        return $this->addAttribute('allowfullscreen', $value);
    }

    /**
     * Sets the `name` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Targetable name that does not start with an underscore, or `null` to
     * remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not a target name.
     *
     * @return static New instance with the updated `name` attribute.
     */
    public function name(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NAVIGABLE_NAME, ElementAttribute::NAME);

        return $this->addAttribute(ElementAttribute::NAME, $value);
    }

    /**
     * Sets the `sandbox` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Space-separated restriction tokens, an empty string to apply all
     * restrictions, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not a list of unique sandbox tokens.
     *
     * @return static New instance with the updated `sandbox` attribute.
     *
     * {@see Sandbox} for predefined enum values.
     */
    public function sandbox(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keywords($value, Sandbox::class, 'sandbox');

        return $this->addAttribute('sandbox', $value);
    }

    /**
     * Sets the `srcdoc` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Inline HTML to embed in place of the `src` attribute, or `null` to
     * remove the attribute.
     *
     * @return static New instance with the updated `srcdoc` attribute.
     */
    public function srcdoc(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute('srcdoc', $value);
    }

    /**
     * Returns the tag enumeration for the `<iframe>` element.
     *
     * @return Block Tag enumeration instance for `<iframe>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::IFRAME;
    }
}
