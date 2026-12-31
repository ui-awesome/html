<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\HasValue;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\core\contracts\form\PlaceholderInterface;
use uiawesome\html\form\mixin\{
    CanBeReadonly,
    CanBeRequired,
    HasAutocomplete,
    HasList,
    HasNumericRange,
    HasPlaceholder,
    HasStep,
};

/**
 * Renders the HTML `<input type="number">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/number
 */
final class InputNumber extends AbstractInput implements PlaceholderInterface, ValueInterface
{
    use CanBeReadonly;
    use CanBeRequired;
    use HasAutocomplete;
    use HasList;
    use HasNumericRange;
    use HasPlaceholder;
    use HasStep;
    use HasValue;

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::NUMBER}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::NUMBER;
    }
}
