<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\{CanBeDisabled, HasControlName, HasForm, HasValue};
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\{ElementAttribute, PopoverTargetAction};
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\core\element\BaseInline;
use uiawesome\html\core\interop\Inline;
use uiawesome\html\form\mixin\HasFormSubmission;
use uiawesome\html\form\values\{ButtonCommand, ButtonType};
use uiawesome\html\helper\Enum;
use UnitEnum;

use function str_starts_with;

/**
 * Renders the HTML `<button>` element.
 *
 * Supports the experimental `command` and `commandfor` attributes. Availability and behavior may vary across browsers.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/button
 * {@see BaseInline} for the base implementation.
 */
final class Button extends BaseInline implements ValueInterface
{
    use CanBeDisabled;
    use HasControlName;
    use HasForm;
    use HasFormSubmission;
    use HasValue;

    /**
     * Sets the `command` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Command value, or `null` to remove the attribute. Accepts
     * predefined values ('show-modal', 'close', 'request-close', 'show-popover', 'hide-popover', 'toggle-popover') or
     * any custom value prefixed with '--'.
     *
     * @throws InvalidArgumentException If the value is not a predefined command or prefixed with '--'.
     *
     * @return static New instance with the updated `command` attribute.
     *
     * {@see ButtonCommand} for predefined enum values.
     */
    public function command(string|Stringable|UnitEnum|null $value): static
    {
        if (str_starts_with(Enum::normalizeStringValue($value ?? ''), '--') === false) {
            AttributeValidator::keyword($value, ButtonCommand::class, 'command');
        }

        return $this->addAttribute('command', $value);
    }

    /**
     * Sets the `commandfor` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value ID of the element to control, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not an ID.
     *
     * @return static New instance with the updated `commandfor` attribute.
     */
    public function commandfor(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::ID, 'commandfor');

        return $this->addAttribute('commandfor', $value);
    }

    /**
     * Sets the `popovertarget` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Popover target ID, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not an ID.
     *
     * @return static New instance with the updated `popovertarget` attribute.
     */
    public function popoverTarget(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::ID, ElementAttribute::POPOVERTARGET);

        return $this->addAttribute(ElementAttribute::POPOVERTARGET, $value);
    }

    /**
     * Sets the `popovertargetaction` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Popover target action ('hide', 'show', 'toggle'), or `null` to
     * remove the attribute.
     *
     * @throws InvalidArgumentException If the provided value is not valid.
     *
     * @return static New instance with the updated `popovertargetaction` attribute.
     */
    public function popoverTargetAction(string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, PopoverTargetAction::class, ElementAttribute::POPOVERTARGETACTION);

        return $this->addAttribute(ElementAttribute::POPOVERTARGETACTION, $value);
    }

    /**
     * Sets the `type` attribute.
     *
     * @param string|UnitEnum|null $value Button type ('button', 'reset', 'submit'), or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `type` attribute.
     *
     * {@see ButtonType} for predefined enum values.
     */
    public function type(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, ButtonType::class, 'type');

        return $this->addAttribute('type', $value);
    }

    /**
     * Returns the tag enumeration for the `<button>` element.
     *
     * @return Inline Tag enumeration instance for `<button>`.
     *
     * {@see Inline} for valid inline-level tags.
     */
    #[Override]
    protected function getTag(): Inline
    {
        return Inline::BUTTON;
    }
}
