<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\form\mixin\{CanBeMultiple, HasList};

/**
 * Renders the HTML `<input type="email">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/email
 */
final class InputEmail extends AbstractInputText
{
    use CanBeMultiple;
    use HasList;

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::EMAIL}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::EMAIL;
    }
}
