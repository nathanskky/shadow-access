# AGENTS.md: guild/access

> For maintainers of guild/access and their agents. App developers start at [docs/index.md](docs/index.md).

The [workspace handbook](../AGENTS.md) covers cross-repo workflow and conventions.

guild/access provides IU Login (OIDC) sign-in: a validating configuration, an authentication service and
a PSR-15 middleware, built on `jumbojett/openid-connect-php`. guild/framework is its only Guild consumer.

The scope is OIDC sign-in only. Group lookups belong to guild/grouper and authorization to
guild/framework; don't add them here.

## Verify

`composer check` must pass. It passes on a clean checkout, so any failure is yours.

## Keeping docs current

Every code change gets a docs check in the same commit. Check README, `docs/`, AGENTS.md, the docblocks
of public classes and the comments at the changed code for anything the change makes wrong or incomplete:

- Update a page that describes the changed behavior.
- If no page covers new public behavior, add one to `docs/` and list it in `docs/index.md`.
- If a maintainer needs a fact the code doesn't show, add a comment where the code is.
- If the behavior is gone, remove its page and its index entry.

Then check the pages that link to a changed page for text that's now wrong, and link a new page from
related pages. A non-obvious choice gets a decision record in `docs/decisions/`.

Public behavior here includes the configuration fields and their rules, the redirect and session rules,
the responses the middleware returns, and what gets logged. `OidcConfiguration`, the service, the
middleware and the exceptions keep their API reference in docblocks, so a change to them updates the
docblock.

## Conventions

- Keep classes under `src/Authentication/OIDC/`, and classes outside the public API under `Internal/` with `@internal`.
- The directory is `OIDC` and the class prefix is `Oidc`; PSR-4 resolves on the directory name.
- Configuration errors extend `InvalidArgumentException`; runtime errors extend `OidcAuthenticationServiceException`.
- New code uses the PSR-7 style, `guard()` and `logoutResponse()`; the exiting style wraps it.
- Write the reason beside every security decision, as the PKCE and redirect comments do.

Adding `final` to a published class here is a breaking change for anyone who extends it, which is why
the two runtime exceptions aren't `final`.

## Tests

- Extend PHPUnit's `TestCase`; there's no project base class.
- Use attributes, never docblock annotations, and static assertions with a message as the third argument.
- Don't use PHPUnit mocks; use Monolog's `TestHandler`, anonymous classes and real Diactoros requests.
- Mark every test that touches the session `#[RunInSeparateProcess]` and `#[PreserveGlobalState(false)]`.
- Scope network-dependent paths out in the class docblock instead of mocking them.

The tests write `$_SESSION` directly after `session_start()`, so a session test that shares a process
leaks state into the next one.

## Gotchas

- The four `guild_oidc_*` session keys are a contract with deployed apps' sessions and with the tests.
- Redirects are local-only on purpose; don't allow absolute URLs in `sanitizeRedirect()`.
- Read `CapturingOidcClient` and the PKCE comment in the service's constructor before changing the client path.
- `.gitignore` ignores `*.env*` with no exception, so an `.env.example` needs a `.gitignore` change first.
- `logs/` and `tmp/` can hold local request and session detail; don't paste them into issues.

The comment at each gotcha's code explains the reason.

IU external (Guest) account code exists only as a stash on the original author's machine. It's untested
and needs dependencies `composer.json` doesn't declare. Don't rebuild it or pop the stash without asking.
