<?php

declare(strict_types=1);

namespace uiawesome\html\form\values;

/**
 * Represents values for the HTML `autocomplete` attribute of the `<form>` element.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/form#autocomplete
 */
enum Autocomplete: string
{
    /**
     * Represents the `off` token. The browser does not complete the controls of the form by default.
     */
    case OFF = 'off';

    /**
     * Represents the `on` token. The browser can complete the controls of the form. This is the default value.
     */
    case ON = 'on';
}
