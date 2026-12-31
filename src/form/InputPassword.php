<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\values\Type;

/**
 * Renders the HTML `<input type="password">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/password
 */
final class InputPassword extends AbstractInputText
{
    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::PASSWORD}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::PASSWORD;
    }
}
