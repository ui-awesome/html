<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\HasValue;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\core\contracts\attribute\ValueInterface;
use uiawesome\html\form\mixin\{HasAutocomplete, HasList, HasNumericRange, HasStep};

/**
 * Renders the HTML `<input type="range">` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/range
 */
final class InputRange extends AbstractInput implements ValueInterface
{
    use HasAutocomplete;
    use HasList;
    use HasNumericRange;
    use HasStep;
    use HasValue;

    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Always {@see Type::RANGE}.
     */
    #[Override]
    protected function getType(): Type
    {
        return Type::RANGE;
    }
}
