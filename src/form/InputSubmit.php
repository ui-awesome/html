<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\HasValue;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\form\mixin\HasFormSubmission;

/**
 * Renders the HTML `<input type="submit">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/submit
 */
final class InputSubmit extends AbstractInput implements ValueInterface
{
    use HasFormSubmission;
    use HasValue;

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::SUBMIT}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::SUBMIT;
    }
}
