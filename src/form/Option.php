<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\{CanBeDisabled, CanBeSelected, HasLabel, HasValue};
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\form\values\SelectTag;
use uiawesome\html\helper\Enum;

use function array_filter;
use function explode;
use function html_entity_decode;
use function implode;
use function in_array;
use function str_replace;
use function strip_tags;

/**
 * Renders the HTML `<option>` element for selectable options.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/option
 * {@see BaseBlock} for the base implementation.
 */
final class Option extends BaseBlock implements ValueInterface
{
    use CanBeDisabled;
    use CanBeSelected;
    use HasLabel;
    use HasValue;

    /**
     * Normalized values selected by the parent element, or `null` to keep the `selected` attribute of the option.
     *
     * @var string[]|null
     */
    private array|null $selectedValues = null;

    /**
     * Returns the attributes, with the `selected` state that the parent element decides.
     *
     * @return mixed[] Attributes of the option.
     */
    #[Override]
    public function getAttributes(): array
    {
        $attributes = parent::getAttributes();

        if ($this->selectedValues !== null) {
            $attributes['selected'] = in_array($this->submittedValue(), $this->selectedValues, true);
        }

        return $attributes;
    }

    /**
     * Sets the values selected by the parent element, which decide whether the option is selected.
     *
     * @param string[] $values Normalized selected values.
     *
     * @return static New instance with the values.
     */
    public function selectedValues(array $values): static
    {
        $new = clone $this;
        $new->selectedValues = $values;

        return $new;
    }

    /**
     * Returns the tag enumeration for the `<option>` element.
     *
     * @return SelectTag Tag enumeration instance for `<option>`.
     */
    #[Override]
    protected function getTag(): SelectTag
    {
        return SelectTag::OPTION;
    }

    /**
     * Returns the value the browser submits for this option.
     *
     * Falls back to the option text when the `value` attribute is absent, so selection matching agrees with what the
     * browser would submit. The text is the markup-free content with ASCII whitespace stripped and collapsed.
     *
     * @return string Submitted value.
     *
     * @see https://html.spec.whatwg.org/multipage/form-elements.html#concept-option-value
     */
    private function submittedValue(): string
    {
        $value = $this->getAttribute(ElementAttribute::VALUE);

        if ($value !== null) {
            return Enum::normalizeStringValue($value);
        }

        $text = html_entity_decode(strip_tags($this->getContent()), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $words = explode(' ', str_replace(["\t", "\n", "\f", "\r"], ' ', $text));

        return implode(' ', array_filter($words, static fn(string $word): bool => $word !== ''));
    }
}
