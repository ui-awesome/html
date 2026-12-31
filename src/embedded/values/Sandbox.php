<?php

declare(strict_types=1);

namespace uiawesome\html\embedded\values;

/**
 * Represents the tokens that lift restrictions in the `sandbox` attribute of `<iframe>`.
 *
 * @see https://html.spec.whatwg.org/multipage/iframe-embed-object.html#attr-iframe-sandbox
 */
enum Sandbox: string
{
    /**
     * Allows downloads.
     */
    case ALLOW_DOWNLOADS = 'allow-downloads';

    /**
     * Allows form submission.
     */
    case ALLOW_FORMS = 'allow-forms';

    /**
     * Allows modal dialogs such as `window.alert()`.
     */
    case ALLOW_MODALS = 'allow-modals';

    /**
     * Allows locking the screen orientation.
     */
    case ALLOW_ORIENTATION_LOCK = 'allow-orientation-lock';

    /**
     * Allows the Pointer Lock API.
     */
    case ALLOW_POINTER_LOCK = 'allow-pointer-lock';

    /**
     * Allows popups.
     */
    case ALLOW_POPUPS = 'allow-popups';

    /**
     * Allows popups that do not inherit the sandbox.
     */
    case ALLOW_POPUPS_TO_ESCAPE_SANDBOX = 'allow-popups-to-escape-sandbox';

    /**
     * Allows starting a presentation session.
     */
    case ALLOW_PRESENTATION = 'allow-presentation';

    /**
     * Keeps the origin of the document instead of an opaque one.
     */
    case ALLOW_SAME_ORIGIN = 'allow-same-origin';

    /**
     * Allows scripts.
     */
    case ALLOW_SCRIPTS = 'allow-scripts';

    /**
     * Allows the content to request access to its unpartitioned storage, as the Storage Access API defines.
     */
    case ALLOW_STORAGE_ACCESS_BY_USER_ACTIVATION = 'allow-storage-access-by-user-activation';

    /**
     * Allows navigating the top-level document.
     */
    case ALLOW_TOP_NAVIGATION = 'allow-top-navigation';

    /**
     * Allows navigating the top-level document after a user gesture.
     */
    case ALLOW_TOP_NAVIGATION_BY_USER_ACTIVATION = 'allow-top-navigation-by-user-activation';

    /**
     * Allows navigating the top-level document to a non-fetch scheme.
     */
    case ALLOW_TOP_NAVIGATION_TO_CUSTOM_PROTOCOLS = 'allow-top-navigation-to-custom-protocols';
}
