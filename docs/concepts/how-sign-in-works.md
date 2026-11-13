# How sign-in works

> For PHP developers who want to know what passes between their app and IU Login, and how guild/access
> keeps the session and redirects safe.

guild/access signs users in with OpenID Connect (OIDC), using the authorization code flow with PKCE. The
middleware and `guard()` run the same steps.

```mermaid
sequenceDiagram
  accTitle: The sign-in round trip between the browser, your app and IU Login
  participant B as Browser
  participant A as Your app (guild/access)
  participant I as IU Login
  B->>A: GET /reports
  A->>A: No sign-in in the session: remember /reports
  A-->>B: Redirect to IU Login with state, nonce and PKCE challenge
  B->>I: Sign in
  I-->>B: Redirect to your redirect URI with a code
  B->>A: GET redirect URI?code=…&state=…
  A->>I: Exchange the code for tokens, then fetch user info
  A->>A: Verify the ID token, start a new session ID, store user info
  A-->>B: Redirect to /reports
  B->>A: GET /reports
  A-->>B: Page, while the ID token hasn't expired
```

<details>
<summary>Diagram as text</summary>

1. The browser asks your app for a page, such as `/reports`.
2. The session holds no sign-in, so guild/access remembers `/reports` and redirects the browser to IU Login. The redirect carries a state value, a nonce and a PKCE challenge.
3. The user signs in at IU Login, which redirects the browser to your redirect URI with a code.
4. guild/access exchanges the code for tokens at IU Login and fetches the user's info.
5. It verifies the ID token, starts a new session ID, and stores the user info in the session.
6. It redirects the browser to `/reports`.
7. Your app serves pages without contacting IU Login until the ID token expires.

</details>

## Sessions

guild/access starts the PHP session if your app hasn't. It sets the session cookie to `HttpOnly`,
`SameSite=Lax` and `Secure`, so the browser sends it only over HTTPS. If your app starts the session
first, guild/access uses that session as it is, and the cookie flags are yours to set.

A sign-in lasts until the ID token's `exp` time. After that, the next request goes through IU Login
again. An ID token with no `exp` counts as already expired.

The session ID changes when sign-in succeeds, so an ID set before sign-in can't be reused afterward.
guild/access uses native PHP sessions, so the session cookie goes out through PHP, not the PSR-7
response. Don't send output before your app emits the response.

## PKCE

guild/access sends a PKCE challenge, `S256` by default, on every sign-in. IU Login's discovery document
doesn't list the methods it supports, so guild/access supplies the method itself. To turn PKCE off, set
`codeChallengeMethod: ''` on the configuration.

## Redirect targets

Every redirect guild/access sends back into your app goes to a path on your own site. A target that
isn't a path starting with `/` falls back to `defaultReturnUrl`. That rule rejects full URLs and forms
such as `//host` or `/\host`, which browsers treat as another site. A link to your app therefore can't
turn its sign-in or sign-out into a redirect to someone else's site.

For the same reason, sign-out doesn't send IU Login a URL to return to, because IU Login requires a full
URL. After signing out at IU Login, the user stays on IU Login's signed-out page.

## Logging

Pass a PSR-3 logger to the service or the middleware to record sign-in events. guild/access logs a
successful sign-in, errors IU Login returns, failed sign-ins and ignored sign-out targets. It logs IU
Login's error details instead of showing them to the browser. Without a logger, nothing is logged.

## Related

- `OidcConfiguration`'s docblock lists every configuration field and its rules.
- [Sign in with the middleware](../guides/sign-in-with-middleware.md) and
  [Sign in without the middleware](../guides/sign-in-without-middleware.md) put this flow in your app.
