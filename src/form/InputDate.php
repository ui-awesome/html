<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\values\Type;

/**
 * Renders the HTML `<input type="date">` element.
 *
 * The value uses the 'yyyy-mm-dd' format (for example, '2017-06-01').
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/date
 * {@see AbstractInputDateTime} for the base implementation.
 */
final class InputDate extends AbstractInputDateTime
{
    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::DATE}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::DATE;
    }
}
