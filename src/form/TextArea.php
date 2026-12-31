<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use InvalidArgumentException;
use Override;
use uiawesome\html\core\attribute\{CanBeDisabled, HasControlName, HasForm};
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\contracts\form\{FormControlInterface, PlaceholderInterface};
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Block;
use uiawesome\html\form\mixin\{
    CanBeReadonly,
    CanBeRequired,
    HasAutocomplete,
    HasDirname,
    HasMaxlength,
    HasMinlength,
    HasPlaceholder,
};
use uiawesome\html\form\values\Wrap;
use UnitEnum;

/**
 * Renders the HTML `<textarea>` element for multiline plain-text input.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/textarea
 * {@see BaseBlock} for the base implementation.
 */
final class TextArea extends BaseBlock implements FormControlInterface, PlaceholderInterface
{
    use CanBeDisabled;
    use CanBeReadonly;
    use CanBeRequired;
    use HasAutocomplete;
    use HasControlName;
    use HasDirname;
    use HasForm;
    use HasMaxlength;
    use HasMinlength;
    use HasPlaceholder;

    /**
     * Sets the `cols` attribute.
     *
     * @param int|string|null $value Visible width in average character widths (positive integer), or `null` to remove
     * the attribute.
     *
     * @throws InvalidArgumentException if the provided value is not a positive integer.
     *
     * @return static New instance with the updated `cols` attribute.
     */
    public function cols(int|string|null $value): static
    {
        AttributeValidator::integer($value, 'cols', 1);

        return $this->addAttribute('cols', $value);
    }

    /**
     * Sets the `rows` attribute.
     *
     * @param int|string|null $value Number of visible text lines (positive integer), or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException if the provided value is not a positive integer.
     *
     * @return static New instance with the updated `rows` attribute.
     */
    public function rows(int|string|null $value): static
    {
        AttributeValidator::integer($value, 'rows', 1);

        return $this->addAttribute('rows', $value);
    }

    /**
     * Sets the `wrap` attribute.
     *
     * @param string|UnitEnum|null $value Line-wrapping behavior ('hard', 'soft', or 'off'), or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `wrap` attribute.
     *
     * {@see Wrap} for predefined enum values.
     */
    public function wrap(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Wrap::class, 'wrap');

        return $this->addAttribute('wrap', $value);
    }

    /**
     * Returns the tag enumeration for the `<textarea>` element.
     *
     * @return Block Tag enumeration instance for `<textarea>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::TEXT_AREA;
    }
}
