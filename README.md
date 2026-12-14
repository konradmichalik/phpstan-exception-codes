<div align="center">

![icon](icon.png)

# PHPStan Exception Codes

</div>

This package provides [PHPStan](https://phpstan.org/) rules for exception codes, as TYPO3 expects them: every `throw` carries a unique, plausible code.

> [!IMPORTANT]
> This package is intended for use in my personal projects only. It is not designed for general use.

## ✨ Features

- Reports a `throw` without an exception code, or with `0`
- Reports codes outside a fixed range, by default the TYPO3 timestamp range
- Reports the same code thrown in more than one place, across all analysed files

## 🔥 Installation

[![Packagist](https://img.shields.io/packagist/v/konradmichalik/phpstan-exception-codes?label=version&logo=packagist)](https://packagist.org/packages/konradmichalik/phpstan-exception-codes)
[![Packagist Downloads](https://img.shields.io/packagist/dt/konradmichalik/phpstan-exception-codes?color=brightgreen)](https://packagist.org/packages/konradmichalik/phpstan-exception-codes)

```bash
composer require konradmichalik/phpstan-exception-codes --dev
```

## 🚀 Quick start

With [`phpstan/extension-installer`](https://github.com/phpstan/extension-installer) the rules are active right after the installation; without it, include `rules.neon` as in [Manual setup](#manual-setup). Run PHPStan as usual:

```bash
vendor/bin/phpstan analyse src
```

A `throw` without a code and one with a code outside the range are reported like this:

```text
 ------ ------------------------------------------------------------------
  Line   ImportService.php
 ------ ------------------------------------------------------------------
  10     Exception is thrown without a code.
         🪪  exceptionCode.missing
  13     Exception code 42 is outside the range 1000000000 to 2147483647.
         🪪  exceptionCode.outOfRange
 ------ ------------------------------------------------------------------
```

## ⚡ Usage

### Manual setup

Without `phpstan/extension-installer`, include the [rules](rules.neon) yourself:

```yaml
# phpstan.neon

includes:
  - %rootDir%/../../konradmichalik/phpstan-exception-codes/rules.neon
```

### Included rules

| Identifier | Reported when |
|------------|---------------|
| `exceptionCode.missing` | `throw new X(...)` passes no code, or `0` |
| `exceptionCode.outOfRange` | The code is outside the configured range |
| `exceptionCode.duplicate` | The same code is thrown in more than one place, reported at every place |

Only `throw new X(...)` is checked, and only when the second constructor parameter of `X` is an `int $code`. Exceptions such as `new HttpProblemException(404, ...)` are skipped. The parameter has to be named `code` and typed `int`, so `?int $code` is skipped. If the code is not passed, the default of the parameter counts. Rethrows (`throw $e`), spread arguments (`new X(...$arguments)`) and codes that are not constant (`$previous->getCode()`) are skipped as well.

Duplicates are collected across all analysed files, so they work with parallel analysis and the result cache. A code can be reported as out of range and as a duplicate at the same time. A constant or enum value shared by several throws counts as a duplicate as well, because the code no longer tells which place threw. Use an inline `@phpstan-ignore exceptionCode.duplicate (reason)` if sharing is intended.

#### Range

The range is fixed, not derived from the current time, so a run gives the same result every day. The defaults match TYPO3 timestamp codes:

```yaml
parameters:
  exceptionCodes:
    minimum: 1000000000
    maximum: 2147483647
```

### Typical overrides

Existing codes that cannot be changed yet belong in the baseline. Ignore a single throw per identifier and path, and keep the reason next to it:

```yaml
parameters:
  ignoreErrors:
    # Code is part of the public API and cannot change before the next major release
    -
      identifier: exceptionCode.duplicate
      path: Classes/Legacy/LegacyService.php
```

Widen the range if a project uses random ten-digit codes instead of timestamps:

```yaml
parameters:
  exceptionCodes:
    maximum: 9999999999
```

## 🧑‍💻 Contributing

Please have a look at [`CONTRIBUTING.md`](CONTRIBUTING.md).

## ⭐ License

This project is licensed under [GNU General Public License 3.0 (or later)](LICENSE.md).
