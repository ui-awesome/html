<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Stringable;
use uiawesome\html\core\attribute\HasValue;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\core\contracts\form\PlaceholderInterface;
use uiawesome\html\form\mixin\{
    CanBeReadonly,
    CanBeRequired,
    HasAutocomplete,
    HasMaxlength,
    HasMinlength,
    HasPlaceholder,
    HasSize,
};
use UnitEnum;

/**
 * Provides the attributes that apply to every single-line text `<input>` control.
 *
 * {@see InputEmail} for the email implementation.
 * {@see InputPassword} for the password implementation.
 * {@see InputSearch} for the search implementation.
 * {@see InputTel} for the telephone implementation.
 * {@see InputText} for the text implementation.
 * {@see InputUrl} for the URL implementation.
 */
abstract class AbstractInputText extends AbstractInput implements PlaceholderInterface, ValueInterface
{
    use CanBeReadonly;
    use CanBeRequired;
    use HasAutocomplete;
    use HasMaxlength;
    use HasMinlength;
    use HasPlaceholder;
    use HasSize;
    use HasValue;

    /**
     * Sets the `pattern` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Pattern value, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `pattern` attribute.
     */
    public function pattern(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(Attribute::PATTERN, $value);
    }
}
