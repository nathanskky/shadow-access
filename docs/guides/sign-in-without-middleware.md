# Sign in without the middleware

> For PHP developers requiring IU Login sign-in in an app with no PSR-15 pipeline.

This guide shows you how to require IU Login sign-in by calling `OidcAuthenticationService` directly.
Use `guard()` if your app returns PSR-7 responses, and `requireAuthentication()` if it's plain PHP
scripts.

## Before you start

- guild/access is installed; the [README](../../README.md#install) shows how.
- Your app has an OIDC client registered with IU Login: a client ID, a client secret and a redirect URI.
- The redirect URI uses `https`, and the page at it runs the same sign-in call as your other pages.

## Create the service

Create an `OidcConfiguration` with your client's values, then the service:

```php
use Guild\Access\Authentication\OIDC\OidcAuthenticationService;
use Guild\Access\Authentication\OIDC\OidcConfiguration;

$config = new OidcConfiguration(
    providerUrl: $_ENV['OIDC_ISSUER'],
    clientId: $_ENV['OIDC_CLIENT_ID'],
    clientSecret: $_ENV['OIDC_CLIENT_SECRET'],
    redirectUri: $_ENV['OIDC_REDIRECT_URI'],
    scopes: ['profile', 'email'],
);

$auth = new OidcAuthenticationService($config, $logger);
```

The logger is an optional PSR-3 `LoggerInterface`. An invalid configuration value throws
`OidcConfigurationException`.

## Require sign-in in a plain PHP script

At the top of each page that requires sign-in, call `requireAuthentication()`:

```php
$auth->requireAuthentication();

$username = $auth->getUserInfo('username');
```

When the user isn't signed in, the call sends a redirect and ends the script. It returns only once the
user is signed in.

## Require sign-in with PSR-7 responses

To keep control of the response, call `guard()`, and return its response when it gives one:

```php
if ($response = $auth->guard($request)) {
    return $response;
}

$username = $auth->getUserInfo('username');
```

`guard()` never ends the script. It returns a redirect to IU Login, or back to the page the user asked
for, or `null` once the user is signed in. Without a request argument, it reads PHP's globals.

To handle failures, catch the exceptions `guard()` documents in its docblock. The middleware answers
`OidcProviderErrorException` with `400`, and `OidcAuthenticationServiceException` or
`Jumbojett\OpenIDConnectClientException` with `401`. Don't echo an exception's message to the browser;
it can carry text from the request's query string.

## Related

- [Sign out](sign-out.md) shows how to end the session.
- [How sign-in works](../concepts/how-sign-in-works.md) explains the round trip, sessions and redirect rules.
