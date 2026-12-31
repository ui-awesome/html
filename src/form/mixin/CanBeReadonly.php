<?php

declare(strict_types=1);

namespace uiawesome\html\form\mixin;

use uiawesome\html\core\attribute\values\Attribute;
use uiawesome\html\core\mixin\HasAttributes;

/**
 * Provides an immutable API for the `readonly` attribute.
 *
 * @mixin HasAttributes
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Attributes/readonly
 */
trait CanBeReadonly
{
    /**
     * Sets the `readonly` attribute.
     *
     * @param bool|null $value Readonly state. Use `true` to make readonly, `false` to make editable, or `null` to
     * remove the attribute.
     *
     * @return static New instance with the updated `readonly` attribute.
     */
    public function readonly(bool|null $value): static
    {
        return $this->addAttribute(Attribute::READONLY, $value);
    }
}
