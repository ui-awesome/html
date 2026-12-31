<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\HasValue;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\form\mixin\HasAutocomplete;

/**
 * Renders the HTML `<input type="hidden">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/hidden
 */
final class InputHidden extends AbstractInput implements ValueInterface
{
    use HasAutocomplete;
    use HasValue;

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::HIDDEN}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::HIDDEN;
    }
}
