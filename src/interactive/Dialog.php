<?php

declare(strict_types=1);

namespace uiawesome\html\interactive;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\Block;
use uiawesome\html\form\{Button, Form};
use uiawesome\html\form\values\{ButtonCommand, Method};
use uiawesome\html\helper\Enum;
use uiawesome\html\interactive\values\Closedby;
use UnitEnum;

/**
 * Renders the HTML `<dialog>` element for modal and non-modal dialogs.
 *
 * Supports the experimental `closedby` attribute. Availability and behavior may vary across browsers.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/dialog
 * {@see BaseBlock} for the base implementation.
 */
final class Dialog extends BaseBlock
{
    /**
     * Button that closes the dialog, or `null` when it has none.
     */
    private Button|null $closeButton = null;

    /**
     * Sets a button that closes the dialog, in place of the one set before. It comes before the content.
     *
     * With the `id` of the dialog, the button has `command="close"` and `commandfor="{id}"` (MDN invoker command pattern).
     * Otherwise, it is wrapped in `<form method="dialog">`.
     *
     * @param Button|string|Stringable|null $button Button instance for full control, button label, or `null` to skip.
     *
     * @return static New instance with the close button.
     */
    public function closeButton(Button|string|Stringable|null $button): static
    {
        if ($button === null) {
            return $this;
        }

        $new = clone $this;
        $new->closeButton = $button instanceof Button ? $button : Button::tag()->content($button);

        return $new;
    }

    /**
     * Sets the `closedby` attribute.
     *
     * @param string|UnitEnum|null $value Dialog close policy ('any', 'closerequest', 'none'), or `null` to remove the
     * attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `closedby` attribute.
     *
     * {@see Closedby} for predefined enum values.
     */
    public function closedby(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Closedby::class, ElementAttribute::CLOSEDBY);

        return $this->addAttribute(ElementAttribute::CLOSEDBY, $value);
    }

    /**
     * Returns the content after the close button.
     *
     * @return string Markup of the content.
     */
    #[Override]
    public function getContent(): string
    {
        $id = Enum::normalizeStringValue($this->getAttribute('id') ?? '');

        $button = match (true) {
            $this->closeButton === null => '',
            $id === '' => Form::tag()->method(Method::DIALOG)->content($this->closeButton)->render(),
            default => $this->closeButton->command(ButtonCommand::CLOSE)->commandfor($id)->render(),
        };

        return Html::lines($button, parent::getContent());
    }

    /**
     * Sets the `open` attribute.
     *
     * @param bool|null $value Open state. Use `true` to show details, `false` to hide, or `null` to remove the
     * attribute.
     *
     * @return static New instance with the updated `open` attribute.
     */
    public function open(bool|null $value): static
    {
        return $this->addAttribute(ElementAttribute::OPEN, $value);
    }

    /**
     * Returns the tag enumeration for the `<dialog>` element.
     *
     * @return Block Tag enumeration instance for `<dialog>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::DIALOG;
    }
}
