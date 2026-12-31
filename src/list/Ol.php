<?php

declare(strict_types=1);

namespace uiawesome\html\list;

use Override;
use Stringable;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Lists;

/**
 * Renders the HTML `<ol>` element for ordered lists.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/ol
 * {@see BaseBlock} for the base implementation.
 */
final class Ol extends BaseBlock
{
    /**
     * Appends multiple `<li>` elements to the ordered list.
     *
     * @param string|Stringable ...$items Items to add as `<li>` elements.
     *
     * @return static New instance with the appended list items.
     */
    public function items(string|Stringable ...$items): static
    {
        $ol = $this;

        foreach ($items as $item) {
            $ol = $ol->li($item);
        }

        return $ol;
    }

    /**
     * Appends a `<li>` element to the ordered list.
     *
     * @param string|Stringable $content Content for the `<li>` element.
     * @param int|string|null $value Optional ordinal value for the list item, or `null` to omit the attribute.
     *
     * @return static New instance with the appended list item.
     */
    public function li(string|Stringable $content, int|string|null $value = null): static
    {
        $li = Li::tag()->content($content);

        if ($value !== null) {
            $li = $li->value($value);
        }

        return $this->appendElement($li);
    }

    /**
     * Sets the `reversed` attribute.
     *
     * @param bool $value Whether the list items are numbered in reverse order.
     *
     * @return static New instance with the updated `reversed` attribute.
     */
    public function reversed(bool $value): static
    {
        return $this->addAttribute('reversed', $value);
    }

    /**
     * Sets the `start` attribute.
     *
     * @param int|null $value Ordinal start value, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `start` attribute.
     */
    public function start(int|null $value): static
    {
        return $this->addAttribute('start', $value);
    }

    /**
     * Returns the tag enumeration for the `<ol>` element.
     *
     * @return Lists Tag enumeration instance for `<ol>`.
     *
     * {@see Lists} for valid list-level tags.
     */
    #[Override]
    protected function getTag(): Lists
    {
        return Lists::OL;
    }
}
