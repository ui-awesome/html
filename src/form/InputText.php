<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\form\mixin\{HasDirname, HasList};

/**
 * Renders the HTML `<input type="text">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/text
 */
final class InputText extends AbstractInputText
{
    use HasDirname;
    use HasList;

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::TEXT}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::TEXT;
    }
}
