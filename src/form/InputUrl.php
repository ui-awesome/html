<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\form\mixin\HasList;

/**
 * Renders the HTML `<input type="url">` element for URL input.
 *
 * The value uses the 'https://' format (for example, 'https://example.com').
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/url
 */
final class InputUrl extends AbstractInputText
{
    use HasList;

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::URL}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::URL;
    }
}
