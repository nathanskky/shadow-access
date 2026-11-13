# Sign in with the middleware

> For PHP developers protecting routes in a PSR-15 app with IU Login.

This guide shows you how to require IU Login sign-in on routes in a PSR-15 pipeline.

## Before you start

- guild/access is installed; the [README](../../README.md#install) shows how.
- Your app has an OIDC client registered with IU Login: a client ID, a client secret and a redirect URI.
- The redirect URI uses `https`.

## Add the middleware

1. Create an `OidcConfiguration` with your client's values:

   ```php
   use Guild\Access\Authentication\OIDC\OidcConfiguration;

   $config = new OidcConfiguration(
       providerUrl: $_ENV['OIDC_ISSUER'],
       clientId: $_ENV['OIDC_CLIENT_ID'],
       clientSecret: $_ENV['OIDC_CLIENT_SECRET'],
       redirectUri: $_ENV['OIDC_REDIRECT_URI'],
       scopes: ['profile', 'email'],
   );
   ```

   An invalid value throws `OidcConfigurationException` here, at construction.

2. Create the middleware, passing a PSR-3 logger if you want sign-in failures logged:

   ```php
   use Guild\Access\Authentication\OIDC\OidcAuthenticationMiddleware;

   $middleware = new OidcAuthenticationMiddleware($config, $logger);
   ```

3. Add the middleware to the pipeline of every route that requires sign-in, and of the route at your
   redirect URI.

The redirect URI must pass through the middleware, because the middleware finishes sign-in when IU Login
sends the user back there.

## Read who signed in

To read the signed-in user's claims in a handler, use the service the middleware exposes:

```php
$username = $middleware->authenticationService->getUserInfo('username');
```

`getUserInfo()` with no argument returns every claim.

## What a visitor sees

| Situation | Response |
|---|---|
| Not signed in | Redirect to IU Login, then back to the page they asked for |
| Signed in | Your handler's response |
| IU Login returned an error, such as a refused consent | `400` with the body `OIDC login failed.` |
| Sign-in failed, such as an invalid token | `401` with an empty body |

Any other exception, such as a network failure, is logged and rethrown for your error handler.

## Related

- [Sign out](sign-out.md) shows how to end the session.
- [How sign-in works](../concepts/how-sign-in-works.md) explains the round trip, sessions and redirect rules.
