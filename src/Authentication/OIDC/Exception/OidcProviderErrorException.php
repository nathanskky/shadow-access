<?php

declare(strict_types=1);

namespace Guild\Access\Authentication\OIDC\Exception;

/**
 * Thrown when the identity provider redirects back with an `error`
 * (e.g. the user denied consent) instead of an authorization code.
 * OidcAuthenticationMiddleware answers it with 400.
 *
 * The message carries the provider's `error` and `error_description` query values,
 * which anyone can set, so never echo it to the browser.
 */
class OidcProviderErrorException extends OidcAuthenticationServiceException
{
}
