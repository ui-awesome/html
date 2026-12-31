<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\form\mixin\HasList;

/**
 * Renders the HTML `<input type="tel">` element for telephone number input.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/tel
 */
final class InputTel extends AbstractInputText
{
    use HasList;

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::TEL}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::TEL;
    }
}
