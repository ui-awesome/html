<?php

declare(strict_types=1);

namespace uiawesome\html\interactive;

use Override;
use Stringable;
use uiawesome\html\core\attribute\HasName;
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\Block;

/**
 * Renders the HTML `<details>` element for disclosure widgets.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/details
 * {@see BaseBlock} for the base implementation.
 */
final class Details extends BaseBlock
{
    use HasName;

    /**
     * Summary, or `null` when the element has none.
     */
    private Summary|null $summary = null;

    /**
     * Returns the content after the summary, which HTML puts first.
     *
     * @return string Markup of the content.
     */
    #[Override]
    public function getContent(): string
    {
        return Html::lines((string) $this->summary, parent::getContent());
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
     * Sets the `<summary>` element, in place of the one set before.
     *
     * It comes first, whatever the order of the calls.
     *
     * Accepts a `Summary` instance for full control, or text content that is automatically wrapped in a `Summary`
     * element.
     *
     * @param string|Stringable|Summary|null $summary Summary instance, content text, or `null` to skip.
     *
     * @return static New instance with the summary element.
     */
    public function summary(string|Stringable|Summary|null $summary): static
    {
        if ($summary === null) {
            return $this;
        }

        $new = clone $this;
        $new->summary = $summary instanceof Summary ? $summary : Summary::tag()->content($summary);

        return $new;
    }

    /**
     * Returns the tag enumeration for the `<details>` element.
     *
     * @return Block Tag enumeration instance for `<details>`.
     *
     * {@see Block} for valid block-level tags.
     */
    #[Override]
    protected function getTag(): Block
    {
        return Block::DETAILS;
    }
}
