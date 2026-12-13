# AGENTS.md

Guidance for coding agents working in this repository.

## Project overview

PHP package `konradmichalik/phpstan-exception-codes`. PHPStan rules for unique, plausible exception codes, as TYPO3 expects them

- Namespace: `KonradMichalik\PhpStanExceptionCodes\` (PSR-4, `src/`)
- Supported PHP versions: `require` in `composer.json`

## Structure

- `src/`: package code
- `tests/`: PHPUnit tests, mirror `src/`

## Development commands

```bash
composer install
composer lint                         # Composer, EditorConfig, PHPStan
composer fix                          # auto-fix (Composer, EditorConfig)
composer test                         # PHPUnit
```

PHPUnit fails on warnings, notices, deprecations and risky tests.

CI runs lint and the tests on the PHP versions in `.github/workflows/tests.yml`, with highest and lowest dependencies, plus a security workflow and OpenSSF Scorecard. `.github/workflows/docs-check.yml` runs the shared repo-docs check (check-docs and markdownlint) on pull requests and pushes to `main`.

## Code style and static analysis

- `declare(strict_types=1)` in every PHP file, `final readonly` where sensible
- PHPStan at level `max` (`phpstan.neon.dist`), the rule fixtures in `tests/Rule/data` are excluded

## Git workflow

- Branch from `main`, open a pull request
- Commit format: `<type>: <description>` with type one of `feat`, `fix`, `refactor`, `docs`, `test`, `chore`, `perf`, `ci`
- The type is mandatory on commits and on PR titles. `.github/workflows/pr-labels.yml` turns it into a label and `.github/release.yml` sorts the generated release notes by it. The scope `security` (`fix(security):`) marks a security fix, a `!` (`feat!:`) a breaking change
- No co-author trailers
