<?php

declare(strict_types=1);

namespace Guild\Access\Authentication\OIDC\Exception;

use Exception;

/**
 * Thrown when sign-in fails at runtime. OidcAuthenticationMiddleware answers it with 401.
 *
 * Not final, because OidcProviderErrorException extends it.
 */
class OidcAuthenticationServiceException extends Exception
{
}
