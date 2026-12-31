<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\HasValue;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\core\contracts\attribute\ValueInterface;

/**
 * Renders the HTML `<input type="reset">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/reset
 */
final class InputReset extends AbstractInput implements ValueInterface
{
    use HasValue;

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::RESET}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::RESET;
    }
}
