<?php

declare(strict_types=1);

namespace uiawesome\html\list;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\validation\{AttributeValidator, Syntax};
use uiawesome\html\core\attribute\values\ElementAttribute;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\Lists;
use UnitEnum;

/**
 * Renders the HTML `<li>` element for list items.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/li
 * {@see BaseBlock} for the base implementation.
 */
final class Li extends BaseBlock implements ValueInterface
{
    /**
     * Sets the `value` attribute.
     *
     * @param bool|float|int|string|Stringable|UnitEnum|null $value Ordinal value in an ordered list, or `null` to remove
     * the attribute. A `bool` is never valid.
     *
     * @throws InvalidArgumentException If the value is not an integer.
     *
     * @return static New instance with the updated `value` attribute.
     */
    #[Override]
    public function value(bool|float|int|string|Stringable|UnitEnum|null $value): static
    {
        AttributeValidator::syntax($value, Syntax::INTEGER, ElementAttribute::VALUE);

        return $this->addAttribute(ElementAttribute::VALUE, $value);
    }

    /**
     * Returns the tag enumeration for the `<li>` element.
     *
     * @return Lists Tag enumeration instance for `<li>`.
     *
     * {@see Lists} for valid list-level tags.
     */
    #[Override]
    protected function getTag(): Lists
    {
        return Lists::LI;
    }
}
