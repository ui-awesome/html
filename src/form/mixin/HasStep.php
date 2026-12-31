<?php

declare(strict_types=1);

namespace uiawesome\html\form\mixin;

use InvalidArgumentException;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;
use uiawesome\html\helper\Enum;
use UnitEnum;

use function strtolower;

/**
 * Provides an immutable API for the `step` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/step
 */
trait HasStep
{
    /**
     * Sets the `step` attribute.
     *
     * @param float|int|string|Stringable|UnitEnum|null $value Step value. Use `any` for no stepping restriction, or
     * `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not `any` or a number '> 0'.
     *
     * @return static New instance with the updated `step` attribute.
     */
    public function step(float|int|string|Stringable|UnitEnum|null $value): static
    {
        if (strtolower(Enum::normalizeStringValue($value ?? '')) !== 'any') {
            AttributeValidator::number($value, Attribute::STEP, 0, true);
        }

        return $this->addAttribute(Attribute::STEP, $value);
    }
}
