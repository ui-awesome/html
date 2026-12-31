<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\HasValue;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\core\contracts\form\CheckedStateInterface;
use uiawesome\html\form\mixin\{CanBeRequired, HasCheckedState};

/**
 * Represents the HTML `<input type="radio">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Element/input/radio
 */
final class InputRadio extends AbstractInput implements CheckedStateInterface, ValueInterface
{
    use CanBeRequired;
    use HasCheckedState;
    use HasValue;

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::RADIO}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::RADIO;
    }
}
