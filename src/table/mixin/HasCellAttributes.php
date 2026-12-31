<?php

declare(strict_types=1);

namespace uiawesome\html\table\mixin;

use InvalidArgumentException;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\mixin\HasAttributes;
use UnitEnum;

/**
 * Provides an immutable API for the attributes that `<td>` and `<th>` share.
 *
 * @mixin HasAttributes
 *
 * @see https://html.spec.whatwg.org/multipage/tables.html#attributes-common-to-td-and-th-elements
 */
trait HasCellAttributes
{
    /**
     * Sets the `colspan` attribute.
     *
     * @param int|string|null $value Number of columns a cell spans ('1' to '1000'), or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not an integer between '1' and '1000'.
     *
     * @return static New instance with the updated `colspan` attribute.
     */
    public function colspan(int|string|null $value): static
    {
        AttributeValidator::integer($value, 'colspan', 1, 1000);

        return $this->addAttribute('colspan', $value);
    }

    /**
     * Sets the `headers` attribute.
     *
     * @param string|UnitEnum|null $value Space-separated list of header cell IDs, or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not a list of unique IDs.
     *
     * @return static New instance with the updated `headers` attribute.
     */
    public function headers(string|UnitEnum|null $value): static
    {
        AttributeValidator::uniqueTokens($value, Syntax::UNIQUE_IDS, 'headers');

        return $this->addAttribute('headers', $value);
    }

    /**
     * Sets the `rowspan` attribute.
     *
     * @param int|string|null $value Number of rows a cell spans ('0' to '65534'), or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException If the value is not an integer between '0' and '65534'.
     *
     * @return static New instance with the updated `rowspan` attribute.
     */
    public function rowspan(int|string|null $value): static
    {
        AttributeValidator::integer($value, 'rowspan', 0, 65534);

        return $this->addAttribute('rowspan', $value);
    }
}
