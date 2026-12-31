<?php

declare(strict_types=1);

namespace uiawesome\html\table;

use Override;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\Html;
use uiawesome\html\core\interop\Table as TableTag;

use function is_string;

/**
 * Renders the HTML `<table>` element for tabular data.
 *
 * The caption, the column groups, the head and the foot take the place that HTML requires, whatever the order of the
 * calls. The bodies, the rows and any other content follow the order of the calls.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/table
 * {@see BaseBlock} for the base implementation.
 */
final class Table extends BaseBlock
{
    /**
     * Markup of the `<caption>`, which HTML puts first.
     */
    private string $caption = '';
    /**
     * Markup of the `<colgroup>` elements, which HTML puts after the caption.
     */
    private string $colgroups = '';
    /**
     * Markup of the `<tfoot>`, which HTML puts last.
     */
    private string $tfoot = '';
    /**
     * Markup of the `<thead>`, which HTML puts before the rows.
     */
    private string $thead = '';

    /**
     * Sets the `<caption>` element of the table, in place of the one set before.
     *
     * Accepts a `Caption` instance for full control, or a string that is automatically wrapped in a `Caption` element.
     *
     * @param Caption|string|null $caption Caption instance, string content, or `null` to skip.
     *
     * @return static New instance with the table caption.
     */
    public function caption(Caption|string|null $caption): static
    {
        if ($caption === null) {
            return $this;
        }

        if (is_string($caption)) {
            $caption = Caption::tag()->content($caption);
        }

        $new = clone $this;
        $new->caption = $caption->render();

        return $new;
    }

    /**
     * Appends a `<colgroup>` element to the table.
     *
     * @param Colgroup $colgroup Table column group element instance.
     *
     * @return static New instance with the appended table column group.
     */
    public function colgroup(Colgroup $colgroup): static
    {
        $new = clone $this;
        $new->colgroups = Html::lines($this->colgroups, $colgroup->render());

        return $new;
    }

    /**
     * Returns the content with every section in its place.
     *
     * @return string Markup of the content.
     */
    #[Override]
    public function getContent(): string
    {
        return Html::lines($this->caption, $this->colgroups, $this->thead, parent::getContent(), $this->tfoot);
    }

    /**
     * Appends a `<tbody>` element to the table.
     *
     * @param Tbody $tbody Table body element instance.
     *
     * @return static New instance with the appended table body.
     */
    public function tbody(Tbody $tbody): static
    {
        return $this->appendElement($tbody);
    }

    /**
     * Sets the `<tfoot>` element of the table, in place of the one set before.
     *
     * @param Tfoot $tfoot Table footer element instance.
     *
     * @return static New instance with the table footer.
     */
    public function tfoot(Tfoot $tfoot): static
    {
        $new = clone $this;
        $new->tfoot = $tfoot->render();

        return $new;
    }

    /**
     * Sets the `<thead>` element of the table, in place of the one set before.
     *
     * @param Thead $thead Table head element instance.
     *
     * @return static New instance with the table head.
     */
    public function thead(Thead $thead): static
    {
        $new = clone $this;
        $new->thead = $thead->render();

        return $new;
    }

    /**
     * Appends a `<tr>` element directly to the table.
     *
     * @param Tr $tr Table row element instance.
     *
     * @return static New instance with the appended table row.
     */
    public function tr(Tr $tr): static
    {
        return $this->appendElement($tr);
    }

    /**
     * Returns the tag enumeration for the `<table>` element.
     *
     * @return TableTag Tag enumeration instance for `<table>`.
     *
     * {@see TableTag} for valid table tags.
     */
    #[Override]
    protected function getTag(): TableTag
    {
        return TableTag::TABLE;
    }
}
