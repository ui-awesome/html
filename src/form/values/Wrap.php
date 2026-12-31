<?php

declare(strict_types=1);

namespace uiawesome\html\form\values;

/**
 * Represents values for the HTML `wrap` attribute.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/textarea#wrap
 */
enum Wrap: string
{
    /**
     * Represents the `hard` token. The browser automatically inserts line breaks (CR+LF) so no line exceeds the
     * width of the control. The `cols` attribute must be specified.
     */
    case HARD = 'hard';

    /**
     * Represents the `soft` token. The browser ensures all line breaks in the value are CR+LF pairs, but no
     * additional line breaks are added. This is the default.
     */
    case SOFT = 'soft';
}
