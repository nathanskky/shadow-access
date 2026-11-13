# guild/access docs

> For PHP developers adding IU Login sign-in to an app.

In a Guild app, the framework sets up IU Login for you; follow
[guild/framework's docs](https://github.com/nathanskky/guild-framework) instead of these guides.

## Guides

- [Sign in with the middleware](guides/sign-in-with-middleware.md) — read when your app has a PSR-15 pipeline.
- [Sign in without the middleware](guides/sign-in-without-middleware.md) — read when your app is plain PHP scripts or builds its own responses.
- [Sign out](guides/sign-out.md) — read when adding a sign-out link.

## Concepts

- [How sign-in works](concepts/how-sign-in-works.md) — read when you need to know what happens between your app and IU Login, or how sessions and redirects are handled.

`OidcConfiguration`, `OidcAuthenticationService` and the exception classes document their arguments,
methods and failure cases in docblocks, which your IDE shows on hover.
