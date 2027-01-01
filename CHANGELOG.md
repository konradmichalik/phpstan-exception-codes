# Changelog

## Unreleased

- PHP 8.2 is no longer supported, PHP 8.3 or higher is required

## 0.1.1

- `exceptionCode.duplicate`: a throw in a trait used by classes in several files is no longer reported as a duplicate, and real duplicates are reported at the trait file

## 0.1.0

Initial release.

- `exceptionCode.missing`: `throw new X(...)` passes no code, or `0`
- `exceptionCode.outOfRange`: the code is outside `exceptionCodes.minimum` to `exceptionCodes.maximum` (defaults `1000000000` to `2147483647`)
- `exceptionCode.duplicate`: the same code is thrown in more than one place
