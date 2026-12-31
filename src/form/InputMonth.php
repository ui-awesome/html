<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\values\Type;

/**
 * Renders the HTML `<input type="month">` element.
 *
 * The value uses the 'yyyy-MM' format (for example, '2017-06').
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/month
 * {@see AbstractInputDateTime} for the base implementation.
 */
final class InputMonth extends AbstractInputDateTime
{
    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::MONTH}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::MONTH;
    }
}
