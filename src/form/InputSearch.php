<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\form\mixin\{HasDirname, HasList};

/**
 * Renders the HTML `<input type="search">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/search
 */
final class InputSearch extends AbstractInputText
{
    use HasDirname;
    use HasList;

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::SEARCH}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::SEARCH;
    }
}
