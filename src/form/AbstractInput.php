<?php

declare(strict_types=1);

namespace uiawesome\html\form;

use Override;
use uiawesome\html\core\attribute\values\Type;
use uiawesome\html\core\element\BaseInput;
use uiawesome\html\core\interop\Voids;

/**
 * Provides the rendering that every `<input>` control shares.
 *
 * Subclasses declare the `type` attribute they render and the attributes that apply to it.
 *
 * {@see BaseInput} for the base implementation.
 */
abstract class AbstractInput extends BaseInput
{
    /**
     * Returns the type rendered as the default `type` attribute.
     *
     * @return Type Type enumeration case for the control.
     */
    abstract protected function getType(): Type;

    /**
     * Returns the tag enumeration for the `<input>` element.
     *
     * @return Voids Tag enumeration instance for `<input>`.
     */
    #[Override]
    protected function getTag(): Voids
    {
        return Voids::INPUT;
    }

    /**
     * Returns the control with its default `type` attribute.
     *
     * @return static New instance with the type returned by {@see getType()}.
     */
    #[Override]
    protected function loadDefault(): static
    {
        return parent::loadDefault()->type($this->getType());
    }

    /**
     * Renders the `<input>` element with its attributes.
     *
     * @return string Rendered HTML for the `<input>` element.
     */
    #[Override]
    protected function run(): string
    {
        return $this->buildElement();
    }
}
