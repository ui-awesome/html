<?php

declare(strict_types=1);

namespace uiawesome\html\metadata;

use InvalidArgumentException;
use Override;
use Stringable;
use uiawesome\html\core\attribute\validation\AttributeValidator;
use uiawesome\html\core\element\BaseBlock;
use uiawesome\html\core\interop\MetadataBlock;
use uiawesome\html\metadata\values\ShadowRootMode;
use UnitEnum;

/**
 * Renders the HTML `<template>` element for inert HTML fragments.
 *
 * Supports experimental declarative shadow DOM attributes. Availability and behavior may vary across browsers.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/template
 * {@see BaseBlock} for the base implementation.
 */
final class Template extends BaseBlock
{
    /**
     * Sets the `shadowrootclonable` attribute.
     *
     * @param bool $value Whether to allow cloning the generated shadow root.
     *
     * @return static New instance with the updated `shadowrootclonable` attribute.
     */
    public function shadowRootClonable(bool $value): static
    {
        return $this->addAttribute('shadowrootclonable', $value);
    }

    /**
     * Sets the `shadowrootdelegatesfocus` attribute.
     *
     * @param bool $value Whether to delegate focus into the generated shadow root.
     *
     * @return static New instance with the updated `shadowrootdelegatesfocus` attribute.
     */
    public function shadowRootDelegatesFocus(bool $value): static
    {
        return $this->addAttribute('shadowrootdelegatesfocus', $value);
    }

    /**
     * Sets the `shadowrootmode` attribute.
     *
     * @param string|UnitEnum|null $value Shadow root mode ('open' or 'closed'), or `null` to remove the attribute.
     *
     * @throws InvalidArgumentException if the provided value is not valid.
     *
     * @return static New instance with the updated `shadowrootmode` attribute.
     *
     * {@see ShadowRootMode} for predefined enum values.
     */
    public function shadowRootMode(string|UnitEnum|null $value): static
    {
        AttributeValidator::keyword($value, ShadowRootMode::class, 'shadowrootmode');

        return $this->addAttribute('shadowrootmode', $value);
    }

    /**
     * Sets the `shadowrootreferencetarget` attribute.
     *
     * @param string|Stringable|UnitEnum|null $value Reference target ID, or `null` to remove the attribute.
     *
     * @return static New instance with the updated `shadowrootreferencetarget` attribute.
     */
    public function shadowRootReferenceTarget(string|Stringable|UnitEnum|null $value): static
    {
        return $this->addAttribute('shadowrootreferencetarget', $value);
    }

    /**
     * Sets the `shadowrootserializable` attribute.
     *
     * @param bool $value Whether to allow serializing the generated shadow root.
     *
     * @return static New instance with the updated `shadowrootserializable` attribute.
     */
    public function shadowRootSerializable(bool $value): static
    {
        return $this->addAttribute('shadowrootserializable', $value);
    }

    /**
     * Returns the tag enumeration for the `<template>` element.
     *
     * @return MetadataBlock Tag enumeration instance for `<template>`.
     *
     * {@see MetadataBlock} for valid metadata block-level tags.
     */
    #[Override]
    protected function getTag(): MetadataBlock
    {
        return MetadataBlock::TEMPLATE;
    }
}
