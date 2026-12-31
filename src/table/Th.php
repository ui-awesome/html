<?php

declare(strict_types=1);

namespace uiawesome\html\table;

use InvalidArgumentException;
use Override;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Table;
use uiawesome\html\table\mixin\HasCellAttributes;
use uiawesome\html\table\values\Scope;
use UnitEnum;

/**
 * Renders the HTML `<th>` element for table header cells.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/th
 * {@see BaseBlock} for the base implementation.
 */
final class Th extends BaseBlock
{
    use HasCellAttributes;

    /**
     * Sets the `abbr` attribute.
     *
     * @param string|UnitEnum|null $value Abbreviated header description, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `abbr` attribute.
     */
    public function abbr(string|UnitEnum|null $value): static
    {
        return $this->addAttribute('abbr', $value);
    }

    /**
     * Sets the `scope` attribute.
     *
     * @param string|UnitEnum|null $value Scope of related cells ('row', 'col', 'rowgroup', 'colgroup'), or `null` to
     * remove the attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `scope` attribute.
     *
     * {@see Scope} for predefined enum values.
     */
    public function scope(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, Scope::class, 'scope');

        return $this->addAttribute('scope', $value);
    }

    /**
     * Returns the tag enumeration for the `<th>` element.
     *
     * @return Table Tag enumeration instance for `<th>`.
     *
     * {@see Table} for valid table tags.
     */
    #[Override]
    protected function getTag(): Table
    {
        return Table::TH;
    }
}
