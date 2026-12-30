# CHANGELOG

## v0.5.0 (2026-12-29)

- BREAKING: Drops support for PHP 8.1 and 8.2, requiring PHP 8.3 or later
- Fixes scrubbing of nested values when their parent also contains a scrubbed key
- Updates development dependencies and tests cassette expiration warnings and errors

## v0.4.0 (2025-12-30)

- Adds support for PHP 8.4 and 8.5
- Drops support for PHP 8.0
- Bumps required php-vcr to 1.8.2

## v0.3.0 (2024-09-19)

- Bumps `php-vcr` from v1.5 to v1.7
- Fixes a bug that wasn't scrubbing nested list values
- Adds `phpstan` and fixes errors

## v0.2.1 (2023-09-01)

- Fixes an incorrect type for the `array` parameter of `isList` which didn't allow for mixed types even though that's the purpose of the function

## v0.2.0 (2023-03-29)

- Gets the VCR cassette directory from VCR instead of needing it from the user, fixes a bug where this would double nest directories when supplied by the user

## v0.1.0 (2023-03-29)

- Initial release
  - Scrub cassette data
  - Warn or error on expired cassettes
  - Setup and teardown cassette tests
  - Setup cassette directory
