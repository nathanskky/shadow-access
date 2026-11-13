# guild/access

IU Login sign-in for PHP apps. It provides an OpenID Connect (OIDC) authentication service and a PSR-15
middleware, and does nothing else: group lookups and authorization belong to other packages.

In a Guild app, [guild/framework](https://github.com/nathanskky/guild-framework) sets up guild/access
for you.

## Install

guild/access requires PHP 8.2 to 8.5, and an OIDC client registered with IU Login.

Add this package's VCS repository to `repositories` in your app's `composer.json`:

```json
{ "type": "vcs", "url": "https://github.com/nathanskky/guild-access.git" }
```

Then install it:

```bash
composer require guild/access:^1.0
```

## Start here

[Sign in with the middleware](docs/guides/sign-in-with-middleware.md) shows you how to require IU Login
sign-in on routes in a PSR-15 app.

## All docs

The [docs index](docs/index.md) lists every guide and concept page.
