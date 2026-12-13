# Upgrading Guide

## Table of contents

- [Unreleased](#unreleased)
- [To 1.4.2](#to-142)
- [To 1.4.1](#to-141)
- [To 1.4.0](#to-140)
- [To 1.3.2](#to-132)
- [To 1.3.1](#to-131)
- [To 1.3.0](#to-130)
- [To 1.2.2](#to-122)
- [To 1.2.1](#to-121)
- [To 1.2.0](#to-120)
- [To 1.1.8](#to-118)
- [To 1.1.7](#to-117)
- [To 1.1.6](#to-116)
- [From 1.1.4 to 1.1.5](#from-114-to-115)
- [From 1.1.3 to 1.1.4](#from-113-to-114)
- [To 1.1.3](#to-113)
- [To 1.1.2](#to-112)
- [To 1.1.1](#to-111)
- [To 1.1.0](#to-110)
  - [Twig Extra Bundle (REQ-TWIG-004)](#twig-extra-bundle-req-twig-004)
  - [Twig-CS-Fixer (maintainers)](#twig-cs-fixer-maintainers)
- [Upgrading from 1.0.41 to the next release](#upgrading-from-1041-to-the-next-release)
- [Upgrading from 1.0.40 to 1.0.41](#upgrading-from-1040-to-1041)
  - [What changed](#what-changed)
- [Upgrading from 1.0.39 to 1.0.40](#upgrading-from-1039-to-1040)
  - [What changed](#what-changed-1)
- [Upgrading from 1.0.38 to 1.0.39](#upgrading-from-1038-to-1039)
  - [What changed](#what-changed-2)
- [Upgrading from 1.0.37 to 1.0.38](#upgrading-from-1037-to-1038)
  - [What changed](#what-changed-3)
- [Upgrading from 1.0.36 to 1.0.37](#upgrading-from-1036-to-1037)
  - [What changed](#what-changed-4)
  - [Action required](#action-required)
- [Upgrading from 1.0.35 to 1.0.36](#upgrading-from-1035-to-1036)
  - [What changed](#what-changed-5)
- [Upgrading from 1.0.34 to 1.0.35](#upgrading-from-1034-to-1035)
  - [What changed](#what-changed-6)
- [Upgrading from 1.0.33 to 1.0.34](#upgrading-from-1033-to-1034)
  - [What changed](#what-changed-7)
- [Upgrading from 1.0.32 to 1.0.33](#upgrading-from-1032-to-1033)
  - [What changed](#what-changed-8)
- [Upgrading from 1.0.31 to 1.0.32](#upgrading-from-1031-to-1032)
  - [What changed](#what-changed-9)
- [Upgrading from 1.0.30 to 1.0.31](#upgrading-from-1030-to-1031)
  - [What changed](#what-changed-10)
- [Upgrading from 1.0.29 to 1.0.30](#upgrading-from-1029-to-1030)
  - [What changed](#what-changed-11)
- [Upgrading from 1.0.27 to 1.0.28](#upgrading-from-1027-to-1028)
  - [What changed](#what-changed-12)
- [Upgrading from 1.0.26 to 1.0.27](#upgrading-from-1026-to-1027)
  - [What changed](#what-changed-13)
- [Upgrading from 1.0.25 to 1.0.26](#upgrading-from-1025-to-1026)
  - [What changed](#what-changed-14)
- [Upgrading from 1.0.24 to 1.0.25](#upgrading-from-1024-to-1025)
  - [What changed](#what-changed-15)
- [Upgrading from 1.0.23 to 1.0.24](#upgrading-from-1023-to-1024)
  - [What changed](#what-changed-16)
- [Upgrading from 1.0.22 to 1.0.23](#upgrading-from-1022-to-1023)
  - [What changed](#what-changed-17)
- [Upgrading from 1.0.21 to 1.0.22](#upgrading-from-1021-to-1022)
  - [What changed](#what-changed-18)
- [Upgrading from 1.0.20 to 1.0.21](#upgrading-from-1020-to-1021)
  - [What changed](#what-changed-19)
- [Upgrading from 1.0.19 to 1.0.20](#upgrading-from-1019-to-1020)
  - [What changed](#what-changed-20)
- [Upgrading from 1.0.18 to 1.0.19](#upgrading-from-1018-to-1019)
  - [What changed](#what-changed-21)
- [Upgrading from 1.0.17 to 1.0.18](#upgrading-from-1017-to-1018)
  - [What changed](#what-changed-22)
- [Upgrading from 1.0.16 to 1.0.17](#upgrading-from-1016-to-1017)
  - [What changed](#what-changed-23)
- [Upgrading from 1.0.15 to 1.0.16](#upgrading-from-1015-to-1016)
  - [What changed](#what-changed-24)
  - [Action for contributors](#action-for-contributors)
- [Upgrading from 1.0.14 to 1.0.15](#upgrading-from-1014-to-1015)
  - [What changed](#what-changed-25)
  - [Action required](#action-required-1)
- [Upgrading from 1.0.13 to 1.0.14](#upgrading-from-1013-to-1014)
  - [What changed](#what-changed-26)
- [Upgrading from 1.0.12 to 1.0.13](#upgrading-from-1012-to-1013)
  - [What changed](#what-changed-27)
- [Upgrading from 1.0.11 to 1.0.12](#upgrading-from-1011-to-1012)
  - [What’s new](#whats-new)
- [Upgrading from 1.0.10 to 1.0.11](#upgrading-from-1010-to-1011)
  - [What’s new](#whats-new-1)
- [Upgrading from 1.0.9 to 1.0.10](#upgrading-from-109-to-1010)
  - [What’s new](#whats-new-2)
- [Upgrading from 1.0.8 to 1.0.9](#upgrading-from-108-to-109)
  - [Twig 4.0+ Compatibility](#twig-40-compatibility)
- [Upgrading from 1.0.7 to 1.0.8](#upgrading-from-107-to-108)
- [Upgrading from 1.0.6 to 1.0.7](#upgrading-from-106-to-107)
  - [Twig 3.15+ Compatibility](#twig-315-compatibility)
- [Upgrading from 1.0.5 to 1.0.6](#upgrading-from-105-to-106)
  - [Code Coverage Target](#code-coverage-target)
- [Upgrading from 1.0.4 to 1.0.5](#upgrading-from-104-to-105)
  - [Wildcard Pattern Matching Fix](#wildcard-pattern-matching-fix)
- [Upgrading from 1.0.3 to 1.0.4](#upgrading-from-103-to-104)
  - [Template Names with Slashes](#template-names-with-slashes)
- [Upgrading from 1.0.2 to 1.0.3](#upgrading-from-102-to-103)
  - [Automatic Route Configuration](#automatic-route-configuration)
- [Upgrading from 1.0.1 to 1.0.2](#upgrading-from-101-to-102)
  - [CI/CD and compatibility](#cicd-and-compatibility)
- [Upgrading from 1.0.0 to 1.0.1](#upgrading-from-100-to-101)
  - [Initial Release](#initial-release)
- [General Upgrade Notes](#general-upgrade-notes)
  - [PHP Version Requirements](#php-version-requirements)
  - [Symfony Version Requirements](#symfony-version-requirements)
  - [Twig Version Requirements](#twig-version-requirements)
  - [Breaking Changes](#breaking-changes)
  - [Getting Help](#getting-help)

## Unreleased

## To 1.4.2

From **1.4.1**:

```bash
composer update nowo-tech/twig-inspector-bundle
```

## To 1.4.1

From **1.4.0**:

```bash
composer update nowo-tech/twig-inspector-bundle
```

## To 1.4.0

From **1.3.2**:

```bash
composer update nowo-tech/twig-inspector-bundle
```

## To 1.3.2

From **1.3.1**:

```bash
composer update nowo-tech/twig-inspector-bundle
```

## To 1.3.1

From **1.3.0**:

```bash
composer update nowo-tech/twig-inspector-bundle
```

From **1.3.0**: no action needed. If you relied on the 1.3.0 behaviour where `/_template/{template}` appeared without importing the bundle routes, import `@NowoTwigInspectorBundle/Resources/config/routes.yaml` under `when@dev` (see [INSTALLATION](INSTALLATION.md)).

## To 1.3.0

From **1.2.2**:

```bash
composer update nowo-tech/twig-inspector-bundle
```

No action required for most apps.

- **Routes (REQ-SF-004)**: keep importing `@NowoTwigInspectorBundle/Resources/config/routes.yaml` under `when@dev` / `when@test`; the file now loads the `#[Route]` attribute of `OpenTemplateController`. Route name `nowo_twig_inspector_template_link` and path `/_template/{template}` are unchanged. Only if your app reads the route's `_controller` default (e.g. a test asserting `nowo_twig_inspector.controller.open_template`) update it to `Nowo\TwigInspectorBundle\Controller\OpenTemplateController`; the old service id still exists.
- **Overlay tooltip (REQ-UX-001)**: names are rendered as text. If you customised the overlay CSS for `<br/>`-separated HTML, the structure is the same (text nodes separated by `<br>`).
- Clear the cache after updating (`php bin/console cache:clear --env=dev`).

## To 1.2.2

From **1.2.1**:

```bash
composer update nowo-tech/twig-inspector-bundle
```

## To 1.2.1

From **1.2.0**:

```bash
composer update nowo-tech/twig-inspector-bundle
```

## To 1.2.0

From **1.1.8** — template path check rejects sibling prefixes; Symfony >=6.4; vitest 4.

```bash
composer update nowo-tech/twig-inspector-bundle
```

- **Symfony 6.4+ required:** constraints are now `^6.4 || ^7.0 || ^8.0` (6.0–6.3 were never tested in CI). Upgrade to Symfony 6.4 first if needed.
- The open-in-IDE endpoint now rejects template files in sibling directories that only share a path prefix with a Twig loader path (e.g. `templates_x/` when `templates/` is configured). Templates inside configured paths are unaffected.

## To 1.1.8

From **1.1.7** — dependency refresh.

```bash
composer update nowo-tech/twig-inspector-bundle
```

- No breaking changes. No application upgrade steps.

## To 1.1.7

From **1.1.6** — Escape is only claimed while the inspector overlay is on, so native popovers and dialogs close again ([#52](https://github.com/nowo-tech/TwigInspectorBundle/issues/52)).

```bash
composer update nowo-tech/twig-inspector-bundle
php bin/console cache:clear
```

- No configuration or API changes. After update, hard-refresh the page so the rebuilt overlay script loads.

## To 1.1.6

From **1.1.5** — REQ-CS-008 Igor FrankenPHP worker audit (igor-php require-dev, igor.json, make igor).

```bash
composer update nowo-tech/twig-inspector-bundle
php bin/console cache:clear
```

- No application upgrade steps for require-dev Igor tooling (REQ-CS-008). Consumers do not pull `igor-php/igor-php` transitively.

This guide helps you upgrade between versions of the Twig Inspector Bundle.

## From 1.1.4 to 1.1.5

No configuration changes. FrankenPHP worker mode with the kernel **not** reset between requests is supported (see [`FRANKENPHP-WORKER-AUDIT.md`](FRANKENPHP-WORKER-AUDIT.md)).

`HtmlCommentsExtension` and `BoxDrawings` now implement `Symfony\Contracts\Service\ResetInterface` with a public `reset(): void` method; if you extend either class and already declare a `reset()` method, make it compatible (and call `parent::reset()`).

```bash
composer update nowo-tech/twig-inspector-bundle
```

## From 1.1.3 to 1.1.4

Minimum PHP is **8.2**. No other application upgrade steps.

```bash
composer update nowo-tech/twig-inspector-bundle
```

## To 1.1.3

No application upgrade steps.

```bash
composer update nowo-tech/twig-inspector-bundle
```

## To 1.1.2

No application upgrade steps. **Demos only:** Hot Reload Bundle `^1.4` (FrankenPHP Mercure/`hot_reload`, `dev`/`test`).

```bash
composer update nowo-tech/twig-inspector-bundle
php bin/console cache:clear
```

## To 1.1.1

From **1.1.0** — Dev-dependency pin (`webmozart/assert` ^1.11) so CI stays installable on PHP 8.1. No host migration.

```bash
composer update nowo-tech/twig-inspector-bundle
```

## To 1.1.0

From **1.0.41** — Adds required Twig Extra (REQ-TWIG-004) and Twig-CS-Fixer. Register TwigExtraBundle if Flex did not.

```bash
composer update nowo-tech/twig-inspector-bundle
php bin/console cache:clear
```

### Twig Extra Bundle (REQ-TWIG-004)

Hosts that render this bundle's Twig templates must install:

```bash
composer require twig/extra-bundle twig/string-extra
```

and enable `Twig\Extra\TwigExtraBundle\TwigExtraBundle`. Flex recipes usually register it automatically.

### Twig-CS-Fixer (maintainers)

Package maintainers: `composer twig:lint` / `composer twig:fix` use `.twig-cs-fixer.php` over `src/` (and `templates/` when present).

## Upgrading from 1.0.41 to the next release

_Placeholder for the next release._

## Upgrading from 1.0.40 to 1.0.41

**Usually no action** for application consumers — overlay assets remain Twig-inlined (no `assets:install` for the inspector UI).

### What changed

- Removed unused `src/Resources/public/` (stale duplicate of Twig-embedded build output).
- FrankenPHP Friendly banner in README; `make demo-smoke` / open-PR gate for maintainers.
- PHPStan: `ignoreErrors: []`; RequestStack adapter uses `instanceof`.
- PHPUnit: `SYMFONY_DEPRECATIONS_HELPER=max[direct]=0`.

```bash
composer update nowo-tech/twig-inspector-bundle
```

## Upgrading from 1.0.39 to 1.0.40

**No action required** for bundle consumers — runtime API and configuration are unchanged. `nowo-tech/phpstan-frankenphp` is **require-dev only** and is **not** installed when you `composer require` / update this bundle in an application.

### What changed

- **Contributors / package maintainers**: After pulling, run `composer update` (or `make install`) so `nowo-tech/phpstan-frankenphp` is available. PHPStan config is now `phpstan.neon.dist` (includes classic + worker FrankenPHP rulesets). Use `make phpstan` / `composer phpstan` and `make down-dev` as documented in [`DEVELOPMENT.md`](DEVELOPMENT.md) and [`CONTRIBUTING.md`](CONTRIBUTING.md).
- **Install command**: Reading existing `routes.yaml` no longer uses `set_error_handler`; behavior for apps remains the same.
- **Runtime**: No configuration or public API changes for applications using the bundle.

## Upgrading from 1.0.38 to 1.0.39

**No action required** for bundle consumers — demo and documentation only.

### What changed

- **Symfony 7 demo removed**: If you used `demo/symfony7/`, switch to `demo/symfony8/` (port **8003**). Bundle runtime compatibility with Symfony 7 is unchanged.

## Upgrading from 1.0.37 to 1.0.38

**No action required** for bundle consumers — demos, tooling, and CI only.

### What changed

- **Demos**: FrankenPHP mode is controlled by `FRANKENPHP_MODE` (`classic`/`worker`) instead of switching Caddyfile solely from `APP_ENV`. Rebuild/recreate demo containers after pulling if you use the demos (`docker compose up -d --force-recreate`). See [`DEMO-FRANKENPHP.md`](DEMO-FRANKENPHP.md).
- **Contributors**: PHP-CS-Fixer now imports FQCNs as `use` statements (`import_symbols`). CI pins for checkout v7 (git-hygiene) and `action-gh-release` v3.0.2.
- **Runtime**: No configuration or API changes for applications using the bundle.

## Upgrading from 1.0.36 to 1.0.37

**Action required** if the bundle was registered outside `dev`/`test`.

### What changed

- **Fail-closed for non-dev environments**: Loading the bundle when `kernel.environment` is not `dev` or `test` throws `LogicException` at container build time.
- **Runtime gates**: HTML/controller comment injection requires an allowed environment **and** `kernel.debug` (so `prod` + `APP_DEBUG=1` no longer injects).
- **Install CLI**: `nowo:twig-inspector:install --env=prod` (or any non-dev/test env) is rejected.
- **Custom env names** (`local`, `staging`, `dev_local`, …) are **not** allowed — only `dev` and `test`.

### Action required

1. Install as a **dev** dependency: `composer require nowo-tech/twig-inspector-bundle --dev`.
2. In `config/bundles.php`, register only for `dev` and `test`:

```php
Nowo\TwigInspectorBundle\NowoTwigInspectorBundle::class => ['dev' => true, 'test' => true],
```

3. Keep routes under `when@dev:` / `when@test:` (see [INSTALLATION.md](INSTALLATION.md) and [SECURITY.md](SECURITY.md)).

Projects that already followed the documented setup need no further changes.

## Upgrading from 1.0.35 to 1.0.36

**No action required** for bundle consumers — contributor tooling, CI hygiene, and documentation only.

### What changed

- **Git hygiene (REQ-GIT-001)**: CI and `make release-check` reject Cursor agent `Co-authored-by` trailers in git history. Contributors should run `make setup-hooks` once and may use `make check-no-cursor-coauthor`. See [`docs/GITHUB_CI.md`](GITHUB_CI.md).
- **Community**: Added [`CODE_OF_CONDUCT.md`](../CODE_OF_CONDUCT.md) (Contributor Covenant 2.1).
- **Dependencies**: Dev lockfile bumps (php-cs-fixer, Rector). No runtime or configuration changes for applications using the bundle.

## Upgrading from 1.0.34 to 1.0.35

**No action required** for bundle consumers — documentation, contributor tooling, and lockfile updates only.

### What changed

- **Spec Kit / docs**: Baseline spec summary and inventory audit note; user stories in `docs/SPEC-DRIVEN-DEVELOPMENT.md` now mirror the product scenarios in `specs/001-baseline/spec.md`. No runtime or configuration changes.
- **Contributors**: `.cursor/sandbox.json` is gitignored (local Cursor sandbox). CI: `actions/cache` v6. Dev lockfile bumps (php-cs-fixer, Rector); demo path-bundle references refreshed.

## Upgrading from 1.0.33 to 1.0.34

**No action required** for bundle consumers — documentation, contributor tooling, CI, and lockfile updates only.

### What changed

- **GitHub Spec Kit**: Baseline spec and 100% code inventory under `specs/001-baseline/`; `.specify/` scaffolding and Cursor Agent skills for maintainers. See [`docs/SPEC-KIT.md`](SPEC-KIT.md) and [`docs/SPEC-DRIVEN-DEVELOPMENT.md`](SPEC-DRIVEN-DEVELOPMENT.md). No runtime or configuration changes for applications using the bundle.
- **CI / contributors**: Codecov action bumped to v7; demo Makefiles define `SERVICE_PHP` and `COMPOSE` for `update-deps`.
- **Dependencies**: Twig 3.28.0 in root lockfile; Symfony 7 and 8 demo lockfiles refreshed. No API or config changes for bundle users.

## Upgrading from 1.0.32 to 1.0.33

**No action required** for bundle consumers — metadata, CI, and lockfile updates only.

### What changed

- **GitHub repository URL**: Documentation and `composer.json` support links now point to `https://github.com/nowo-tech/TwigInspectorBundle`. If you bookmarked or linked to the old `twig-inspector-bundle` path, update those URLs. Installing via `composer require nowo-tech/twig-inspector-bundle` is unchanged.
- **CI / contributors**: Release workflow uses `action-gh-release` v3.0.0; sync workflow uses `github-script` v9.
- **Dependencies**: Symfony patch updates in lockfiles only; no runtime or configuration changes for bundle users.

## Upgrading from 1.0.31 to 1.0.32

**No action required** for bundle consumers — demo, documentation, CI, and contributor tooling changes only.

### What changed

- **Symfony 6.4 demo removed**: If you used `demo/symfony6/`, switch to `demo/symfony7/` (port **8002**) or `demo/symfony8/` (port **8003**). Bundle runtime compatibility with Symfony 6 is unchanged.
- **Demo Docker images**: Rebuild demo containers to pick up `intl` and `pcov` (`make -C demo build DEMO=symfony7` or `symfony8`, then restart). Demo tests and `make test-coverage-all` expect the new images.
- **Demo ports**: Symfony 7 and 8 default to **8002** and **8003** respectively (see each demo’s `.env.example`). Align local `.env` if you still have `PORT=8001` from an old copy.
- **CI / contributors**: Matrix now includes Symfony 7.4 and 8.1; CodeRabbit config added for PR reviews.

## Upgrading from 1.0.30 to 1.0.31

**No action required** for bundle consumers — demo and documentation improvements only.

### What changed

- **Demos (Docker)**: Stronger DNS defaults for Composer inside containers; if you use the demos, **recreate** containers after pulling (`docker compose down && docker compose up -d --force-recreate`). Default published ports without `.env`: Symfony 7 uses host **8002**, Symfony 8 uses **8003** (see each demo’s `.env.example`).
- **Documentation**: `docs/DEMO.md` troubleshooting for DNS and port binding issues.

## Upgrading from 1.0.29 to 1.0.30

**No action required** — backward-compatible release for bundle users (tooling/demo reliability and CI workflow fixes).

### What changed

- **Demo Docker Compose**: Added explicit DNS resolvers in Symfony 6/7/8 demo `docker-compose.yml` files to avoid intermittent `repo.packagist.org` resolution failures in Docker/WSL environments.
- **Release workflows**: GitHub release flow is now race-safe (`release.yml` concurrency + pinned `action-gh-release` + no generated notes in that step; `sync-releases.yml` no longer runs on tag push).
- **Scrutinizer**: Kept compatible with worker limitations (Node 16, PHP coverage only there). Frontend Vitest/pnpm remains on GitHub Actions.
- **Dependencies**: Symfony polyfills updated in lockfiles; no runtime or configuration changes required for bundle consumers.

## Upgrading from 1.0.27 to 1.0.28

**No action required** — backward-compatible release for bundle users (internal refactors and contributor-facing file naming only).

### What changed

- **TypeScript file names**: Frontend sources under `src/Resources/assets/src` now use **kebab-case** basenames (e.g. `block-storage.ts`, `overlay.ts`, `filter-match.ts`). Imports in the repo are updated; consuming apps do not import these paths directly.
- **`logger.ts` / `overlay.ts`**: Internal refactor only (same public behavior).

## Upgrading from 1.0.26 to 1.0.27

**No action required** — backward-compatible release for bundle users.

### What changed

- **Repository automation**: Added `CODEOWNERS`, pull request template, and `sync-releases.yml` (GitHub Releases backfill for `v*` tags). No impact on runtime behavior.
- **Developer workflow**: PHP/TS coverage summary scripts live under `.scripts/`; `make test-coverage` and `make test-ts` call those paths. Root `.gitignore` lists `coverage-php.txt` and `coverage-ts.txt`.
- **Scrutinizer**: Node 16 in `.scrutinizer.yml` so external CI can install frontend dependencies with a current lockfile.
- **Demos**: Minor `.gitignore`, `.env.example`, `Makefile`, and lockfile updates for Symfony 6/7/8 demos; `docs/DEMO.md` refreshed.

## Upgrading from 1.0.25 to 1.0.26

**No action required** - backward-compatible release.

### What changed
- **Test/log noise reduction**: Integration fixtures now include `templates/base.html.twig`, and the open-template integration test uses that real template. This avoids the previous noisy `Template "base.html.twig" not found` log line during coverage runs.
- **Colored CLI output**: `composer test` and `composer test-coverage` now force PHPUnit colors (`--colors=always`) so colored output remains visible even when piped (e.g. with `tee`).
- **Coverage summary helper**: Added `.scripts/php-coverage-percent.sh` used by `make test-coverage` to print a final global PHP lines coverage summary with color bands (`<50` red, `50-85` orange, `>85` green).
- **Docs**: Updated setup and demo documentation for the FrankenPHP-based demo stack and refreshed related examples.

No configuration changes for bundle users.

## Upgrading from 1.0.24 to 1.0.25

**No action required** — backward-compatible release.

### What changed
- **Twig overrides**: A new compiler pass (`TwigPathsPass`) registers the bundle's views path with the native Twig loader. If you override bundle templates in `templates/bundles/NowoTwigInspectorBundle/`, they are now correctly consulted first (same behavior as other Symfony bundles).
- **Documentation**: New [USAGE.md](USAGE.md) with step-by-step usage, filter, shortcuts, full panel, overriding templates, and troubleshooting.
- **Dependencies**: Composer and demo app locks updated; code style (PHP CS Fixer) applied.

No configuration changes for bundle users.

## Upgrading from 1.0.23 to 1.0.24

**No action required** — backward-compatible release (CI and test compatibility only).

### What changed
- **CI**: The GitHub Actions workflow now pins `symfony/console` to the same major version as the rest of the Symfony stack, avoiding compatibility issues when running tests (e.g. PHP 8.4 with Symfony 6.4).
- **Tests**: The integration test that runs the install command uses `addCommand()` on Symfony Console 7.0+ and `add()` on 6.4, so CI passes on all supported matrix combinations.

No configuration or API changes for bundle users.

## Upgrading from 1.0.22 to 1.0.23

**No action required** — backward-compatible release (tests and coverage only).

### What changed
- **TypeScript tests**: New tests for the frontend entry point (`index.test.ts`), BlockStorage (sort and controller range with text node), and Overlay (filter highlights, click handler). Coverage now includes `index.ts` and `types.ts`; thresholds are 100% for lines/statements/functions and 99.5% for branches.
- **Overlay**: Click handling is in a dedicated `handleBlockClick()` method (internal refactor; no API or behavior change).
- **Development**: Running `make assets-test` enforces the new coverage thresholds. No impact on bundle users.

No configuration changes for bundle users.

## Upgrading from 1.0.21 to 1.0.22

**No action required** — backward-compatible release (test robustness only).

### What changed
- **Tests**: InstallCommand unit tests now normalize console output so they pass when SymfonyStyle wraps warning/note blocks with line breaks and borders. No change to bundle behavior or configuration.

No configuration changes for bundle users.

## Upgrading from 1.0.20 to 1.0.21

**No action required** — backward-compatible release (bug fix).

### What changed
- **InstallCommand**: Help text is now set in `configure()` instead of the `AsCommand` attribute so the command works with Symfony Console 6.4 (PHP 8.1). Output of `php bin/console nowo:twig-inspector:install --help` is unchanged.

No configuration changes for bundle users.

## Upgrading from 1.0.19 to 1.0.20

**No action required** — backward-compatible release (bug fix and tooling).

### What changed
- **DataCollector**: Service definition fixed so the collector receives the correct constructor arguments (`ControllerRenderSubscriber`, `?Twig\Environment`, and config parameters). If you had a custom decoration or override of this service, ensure it matches the constructor signature; normal installs are unaffected.
- **Development**: `make release-check` now runs TypeScript tests (`assets-test`) as well. No impact on bundle users.

No configuration changes for bundle users.

## Upgrading from 1.0.18 to 1.0.19

**No action required** — backward-compatible release.

### What changed
- **DataCollector**: Profiler serialization fix so the collector works correctly after unserialize (e.g. PHP 8.5, profiler storage). No configuration or API changes.
- **Demos**: Symfony 6 demo runs without FrankenPHP worker for stability; Symfony 7/8 demos unchanged. Demo Dockerfile entrypoints install Composer dependencies when missing.

No configuration changes for bundle users.

## Upgrading from 1.0.17 to 1.0.18

**No action required** — backward-compatible release (tooling and demos only).

### What changed
- **CI/Docker**: Single docker-compose for tests; root Dockerfile on PHP 8.2 with Node.js. If you rely on `docker-compose.test.yml`, use the main `docker-compose.yml` and Makefile targets instead.
- **Makefile**: New/updated targets for demos and container readiness; run `make help` for details.
- **Demos**: Each demo (Symfony 6, 7, 8) has a README and updated Makefile/docker-compose.

No configuration or API changes for bundle users.

## Upgrading from 1.0.16 to 1.0.17

**No action required** — backward-compatible release.

### What changed
- **Controller**: Defensive handling for non-string namespaces in FilesystemLoader path collection.
- **Demos**: HTTP on port 80 instead of HTTPS on 443. Rebuild images with `make build` if you run demos locally.
- **Development**: Asset and clean targets run inside the container; run `make up` first. Demo Makefiles: `make build`, `make update-bundle`.

No configuration changes required for bundle users.

## Upgrading from 1.0.15 to 1.0.16

**Action for contributors** — if you use the Makefile for assets, update your commands.

### What changed
- **DependencyInjection**: The extension no longer duplicates configuration via `setArgument()`. Configuration flows only through parameters; behavior is unchanged.
- **Makefile**: Asset targets renamed — `build-assets` → `assets`, `build-assets-dev` → `assets-dev`, `watch-assets` → `assets-watch`, `clean-assets` → `assets-clean`.

### Action for contributors
If you run `make build-assets`, use `make assets` instead. Run `make help` for the full target list. No changes needed for bundle users who don't contribute to the repo.

## Upgrading from 1.0.14 to 1.0.15

**Action recommended** — ensure routes are restricted to dev/test.

### What changed
- **Prod restriction**: The "open in IDE" controller now returns 404 in `prod` regardless of route configuration. This is a safety measure; you should still only import routes in dev/test.
- **Routes**: The recipe uses `when@dev:` and `when@test:` in `config/routes.yaml`. If you added routes manually without this restriction, update them as shown in INSTALLATION.md.
- **ChainLoader**: Template path validation now supports projects using `ChainLoader` (multiple Twig template directories). No configuration changes needed.

### Action required
If your `config/routes.yaml` imports Twig Inspector routes without `when@dev:` / `when@test:`, update it:

```yaml
when@dev:
    nowo_twig_inspector:
        resource: '@NowoTwigInspectorBundle/Resources/config/routes.yaml'

when@test:
    nowo_twig_inspector:
        resource: '@NowoTwigInspectorBundle/Resources/config/routes.yaml'
```

No breaking changes for projects already restricting routes to dev/test.

## Upgrading from 1.0.13 to 1.0.14

**No action required** — backward-compatible release.

### What changed
- **Internal**: Service IDs for some bundle services now use FQCN (fully qualified class names). If you referenced these by ID in your code (e.g. for decoration), update the reference. The controller `nowo_twig_inspector.controller.open_template` is unchanged for route compatibility.
- **Dependencies**: Composer lock file updated.

No breaking changes for typical usage; no configuration changes required.

## Upgrading from 1.0.12 to 1.0.13

**No action required** — documentation-only release.

### What changed
- **Documentation**: Asset pipeline (TypeScript source → JavaScript output) is now documented in DEVELOPMENT.md and CONTRIBUTING.md. The bundle requires both: TS for the build and compiled JS for runtime. Asset locations (`assets/src`, `views/assets/dist`, `public/assets`) are documented.
- **.gitattributes**: Fixed malformed line that could cause git attribute parsing errors.

No code or configuration changes; no breaking changes.

## Upgrading from 1.0.11 to 1.0.12

**No action required** — backward-compatible release.

### What’s new
- **`inject_on_sub_requests`**: New configuration option (bool, default `false`). When your application renders the main HTML during a sub-request (e.g. fragment-based layout), the inspector may show all templates as "sub-request" and not inject comments. Set `inject_on_sub_requests: true` in `config/packages/nowo_twig_inspector.yaml` to enable injection on sub-requests so the inspector works in those setups.
- **Overlay off by default**: With the inspector enabled, the overlay no longer starts on automatically. Click the `</>` icon in the toolbar to turn the overlay on (green); click again to turn it off (yellow). This avoids the overlay being active until you need it.
- **Toolbar dropdown**: Filter and Rescan in the collector dropdown are now initialized more reliably (after DOM ready), so they should always appear when you open the Twig Inspector dropdown.

No breaking changes; existing configuration and behavior are unchanged.

## Upgrading from 1.0.10 to 1.0.11

**No action required** — backward-compatible release.

### What’s new
- **Controllers tab**: In the Twig Inspector profiler panel, a new **Controllers** tab lists every controller invoked in the request. The **main** controller (the one that handled the page) is labeled **Main**; controllers used via `{{ render(controller(...)) }}` are labeled **Fragment**, with a **Renders** count per controller.
- **Controller HTML comments**: When the inspector is enabled, the HTML source includes comments for controllers in the same style as Twig blocks: `<!-- ┏ controller: FQCN::method [main] template: path -->` after `<body>` for the main controller, and `<!-- ┏ … [fragment] … -->` / `<!-- ┗ /controller -->` around each fragment’s output. Fragment output (e.g. a `<div>…</div>` from `render(controller(...))`) is now wrapped with these comments so you can see controller and template in the source.
- **Overlay and controller comments**: The overlay recognizes these controller comments: when you hover over an element inside a controller range, the tooltip shows the controller (and template when available), in order: controller principal, then controller fragment (if any), then Twig templates in flow order. You can filter by “controller”, “main”, or “fragment” like with template names.
- **Templates & Blocks panels**: The **Count** column was renamed to **Renders** and now shows the number of times each template or block was rendered (each render produces two HTML comments). A short hint in the panel explains this.

No breaking changes; existing configuration and behavior are unchanged.

## Upgrading from 1.0.9 to 1.0.10

**No action required** — backward-compatible release.

### What’s new
- **Panel**: “How to use” is now a **tab** in the full collector panel (first tab). The toolbar dropdown no longer shows the long “How to use” text.
- **Filter**: You can filter by template **path** (not only name) and use **comma-separated** terms (e.g. `header, footer`). When the filter is active, matching blocks get persistent highlight frames.
- **Template timing**: If you saw “No template timing data” in the panel, it should now show times when the Twig profiler is enabled (Symfony Bridge extension is now detected).
- **Docs**: New [USAGE.md](USAGE.md), screenshots in README (`docs/img/`), and clearer overlay instructions.

No breaking changes; existing configuration and behavior are unchanged.

## Upgrading from 1.0.8 to 1.0.9

### Twig 4.0+ Compatibility

**No action required** - This is a backward-compatible fix.

The bundle has been updated to add the `#[\Twig\Attribute\YieldReady]` attribute to the `NodeStart` class to maintain compatibility with Twig 4.0+ and eliminate deprecation warnings.

**What changed:**
- Added `YieldReady` attribute to `NodeStart` class (matching `NodeEnd` which already had it)
- Internal implementation updated to avoid deprecation warnings in Twig 4.0+
- No breaking changes to the public API
- All existing functionality remains the same

**If you see deprecation warnings:**
- Update to version 1.0.9 or later
- The bundle is fully compatible with Twig 3.8 through 4.0

## Upgrading from 1.0.7 to 1.0.8

**No action required** — backward-compatible release.

Packagist search optimization and documentation updates only. No code or configuration changes.

## Upgrading from 1.0.6 to 1.0.7

### Twig 3.15+ Compatibility

**No action required** - This is a backward-compatible fix.

The bundle has been updated to use `Twig\Node\BodyNode` instead of directly instantiating `Twig\Node\Node` to maintain compatibility with Twig 3.15+ and future Twig 4.0.

**What changed:**
- Internal implementation updated to avoid deprecation warnings
- No breaking changes to the public API
- All existing functionality remains the same

**If you see deprecation warnings:**
- Update to version 1.0.7 or later
- The bundle is fully compatible with Twig 3.8 through 4.0

## Upgrading from 1.0.5 to 1.0.6

### Code Coverage Target

**No action required** - This is a documentation update.

The minimum code coverage requirement has been adjusted from 100% to 97.5% to reflect realistic testing limitations for edge cases (filesystem permissions, etc.).

## Upgrading from 1.0.4 to 1.0.5

### Wildcard Pattern Matching Fix

**No action required** - This is a bug fix.

The wildcard pattern matching in template/block exclusion has been fixed. Patterns like `admin/*` and `email/*.html.twig` now work correctly.

## Upgrading from 1.0.3 to 1.0.4

### Template Names with Slashes

**No action required** - This is a bug fix.

The bundle now correctly handles template names with slashes (e.g., `admin/users/list.html.twig`). The route pattern has been updated to allow slashes while maintaining security against path traversal attacks.

## Upgrading from 1.0.2 to 1.0.3

### Automatic Route Configuration

**No action required** - Routes are now automatically configured.

The `InstallCommand` and Flex Recipe now automatically create/update `config/routes.yaml` with the bundle's route import. If you previously added the routes manually, the bundle will detect and not duplicate the import.

**Manual installation:**
If you prefer to configure routes manually, you can still do so by adding the following to `config/routes.yaml`:

```yaml
when@dev:
    nowo_twig_inspector:
        resource: '@NowoTwigInspectorBundle/Resources/config/routes.yaml'
```

## Upgrading from 1.0.1 to 1.0.2

### CI/CD and compatibility

**No action required** — backward-compatible update.

CI/CD fixes (PHP/Symfony matrix, PHPUnit constraint for PHP 8.1, PHP-CS-Fixer). No configuration or API changes.

## Upgrading from 1.0.0 to 1.0.1

### Initial Release

**No action required** - This is the first stable release.

If you're upgrading from a pre-release version, ensure you have:
- PHP >= 8.1, < 8.6
- Symfony >= 6.0 || >= 7.0 || >= 8.0
- Twig >= 3.8 || >= 4.0
- Symfony Web Profiler Bundle (for development)

## General Upgrade Notes

### PHP Version Requirements

- **Minimum**: PHP 8.1
- **Maximum**: PHP < 8.6

### Symfony Version Requirements

- **Supported**: Symfony 6.0, 7.0, and 8.0
- The bundle is tested against all three major Symfony versions

### Twig Version Requirements

- **Minimum**: Twig 3.8
- **Maximum**: Twig 4.0 (and future versions)
- The bundle is fully compatible with Twig 3.8 through 4.0

### Breaking Changes

This bundle follows [Semantic Versioning](https://semver.org/), so:
- **Major versions** (x.0.0) may contain breaking changes
- **Minor versions** (1.x.0) add new features in a backward-compatible manner
- **Patch versions** (1.0.x) contain bug fixes and are backward-compatible

### Getting Help

If you encounter issues during upgrade:
1. Check the [CHANGELOG.md](CHANGELOG.md) for detailed changes
2. Review the [CONFIGURATION.md](CONFIGURATION.md) for configuration options
3. Open an issue on [GitHub](https://github.com/nowo-tech/TwigInspectorBundle/issues)

