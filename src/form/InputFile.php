<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\{Attribute, Type};
use uiawesome\html\form\mixin\{CanBeMultiple, CanBeRequired};
use uiawesome\html\form\values\Capture;
use uiawesome\html\helper\{Enum, Naming};
use UnitEnum;

use function is_bool;

/**
 * Renders the HTML `<input type="file">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/file
 */
final class InputFile extends AbstractInput
{
    use CanBeMultiple;
    use CanBeRequired;

    /**
     * Sets the `accept` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Accept value, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `accept` attribute.
     */
    public function accept(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute(Attribute::ACCEPT, $value);
    }

    /**
     * Sets the `capture` attribute.
     *
     * @param bool|string|Stringable|UnitEnum|null $value Camera to use ('environment' or 'user'), `true` to let the
     * browser choose, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not valid.
     *
     * @return static New instance with the updated `capture` attribute.
     *
     * {@see Capture} for predefined enum values.
     */
    public function capture(bool|string|Stringable|UnitEnum|null $value): static
    {
        if (is_bool($value) === false) {
            AttributeValidator::keyword($value, Capture::class, Attribute::CAPTURE);
        }

        return $this->addAttribute(Attribute::CAPTURE, $value);
    }

    /**
     * Returns the array of HTML attributes for the element.
     *
     * @return mixed[] Attributes array using array notation for named multiple-file inputs and omitting an empty name and
     * the unsupported `value` attribute.
     */
    #[Override]
    public function getAttributes(): array
    {
        $attributes = parent::getAttributes();

        $name = Enum::normalizeStringValue($attributes['name'] ?? '');

        // the `value` attribute does not apply to a file input, and an empty name is not valid
        unset($attributes['name'], $attributes['value']);

        if ($name !== '') {
            $attributes['name'] = ($attributes['multiple'] ?? false) === false
                ? $name
                : Naming::generateArrayableName($name);
        }

        return $attributes;
    }

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::FILE}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::FILE;
    }
}
