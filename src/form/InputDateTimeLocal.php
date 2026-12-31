<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\values\Type;

/**
 * Renders the HTML `<input type="datetime-local">` element.
 *
 * The value uses the 'YYYY-MM-DDTHH:mm' format (for example, '2018-06-12T19:30').
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/datetime-local
 * {@see AbstractInputDateTime} for the base implementation.
 */
final class InputDateTimeLocal extends AbstractInputDateTime
{
    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::DATETIME_LOCAL}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::DATETIME_LOCAL;
    }
}
