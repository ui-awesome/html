<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use InvalidArgumentException;
use Override;
use uiawesome\html\core\attribute\HasValue;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\form\mixin\{HasAutocomplete, HasList};
use uiawesome\html\form\values\Colorspace;
use UnitEnum;

/**
 * Renders the HTML `<input type="color">` element.
 *
 * Supports the experimental `alpha` and `colorspace` attributes. Availability and behavior may vary across
 * browsers.
 *
 * The value must be a valid CSS `<color>` value; defaults to '#000000' if omitted or invalid.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/color
 */
final class InputColor extends AbstractInput implements ValueInterface
{
    use HasAutocomplete;
    use HasList;
    use HasValue;

    /**
     * Sets the `alpha` attribute.
     *
     * @param bool $value Whether to allow the user to manipulate the color's alpha channel.
     *
     * @return static New instance with the updated `alpha` attribute.
     */
    public function alpha(bool $value): static
    {
        return $this->addAttribute('alpha', $value);
    }

    /**
     * Sets the `colorspace` attribute.
     *
     * @param string|UnitEnum|null $value Color space ('limited-srgb' or 'display-p3'), or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `colorspace` attribute.
     *
     * {@see Colorspace} for predefined enum values.
     */
    public function colorspace(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Colorspace::class, 'colorspace');

        return $this->addAttribute('colorspace', $value);
    }

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::COLOR}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::COLOR;
    }
}
