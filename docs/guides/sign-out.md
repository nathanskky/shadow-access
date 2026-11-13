# Sign out

> For PHP developers adding a sign-out link to an app that uses guild/access.

This guide shows you how to end a user's IU Login session.

## Before you start

- Your app signs users in with guild/access, as in [Sign in with the middleware](sign-in-with-middleware.md)
  or [Sign in without the middleware](sign-in-without-middleware.md).
- You have the `OidcAuthenticationService`. With the middleware, it's `$middleware->authenticationService`.

## Sign the user out

To sign out and get a response to return, call `logoutResponse()`:

```php
return $auth->logoutResponse('/goodbye');
```

In a plain PHP script, call `logout()` instead. It sends the redirect and ends the script:

```php
$auth->logout('/goodbye');
```

Both clear the sign-in from the session. If the user is signed in, the redirect goes to IU
Login's sign-out, and the user lands on IU Login's own signed-out page. Otherwise the redirect goes to
the path you passed.

The path must start with `/`. Any other value, such as a full URL, is ignored in favor of the
configuration's `defaultReturnUrl`, and a warning is logged.

## Related

- [How sign-in works](../concepts/how-sign-in-works.md) explains why redirects stay on your own site.
