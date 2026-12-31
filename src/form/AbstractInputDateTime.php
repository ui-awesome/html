<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\HasValue;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\form\mixin\{CanBeReadonly, CanBeRequired, HasAutocomplete, HasList, HasStep};
use UnitEnum;

/**
 * Provides the attributes that apply to every temporal `<input>` control.
 *
 * Subclasses document the value format that they expect.
 *
 * {@see InputDate} for the date implementation.
 * {@see InputDateTimeLocal} for the local date and time implementation.
 * {@see InputMonth} for the month implementation.
 * {@see InputTime} for the time implementation.
 * {@see InputWeek} for the week implementation.
 */
abstract class AbstractInputDateTime extends AbstractInput implements ValueInterface
{
    use CanBeReadonly;
    use CanBeRequired;
    use HasAutocomplete;
    use HasList;
    use HasStep;
    use HasValue;

    /**
     * Sets the `max` attribute.
     *
     * @param float|int|string|Stringable|UnitEnum|null $value Maximum value, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `max` attribute.
     */
    public function max(float|int|string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, Attribute::MAX);

        return $this->addAttribute(Attribute::MAX, $value);
    }

    /**
     * Sets the `min` attribute.
     *
     * @param float|int|string|Stringable|UnitEnum|null $value Minimum value, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is blank.
     *
     * @return static New instance with the updated `min` attribute.
     */
    public function min(float|int|string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::NON_BLANK, Attribute::MIN);

        return $this->addAttribute(Attribute::MIN, $value);
    }
}
