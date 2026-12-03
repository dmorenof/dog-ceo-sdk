# Changelog

## [0.1.1] — 2026-12-03

New package name: `sdk-generator/dog-ceo-sdk`. The repository moved to the [sdk-generator](https://github.com/sdk-generator) organization; install it with `composer require sdk-generator/dog-ceo-sdk`. The package declares `replace: dmorenof/dog-ceo-sdk`, and `dmorenof/dog-ceo-sdk` is abandoned in favour of the new name. Requires `sdk-generator/sdk-runtime` `^1.15.0` (the new name of `dmorenof/sdk-runtime`). The namespace and the code are unchanged.

## [0.1.0] — 2026-12-03

First version, generated with sdk-generator (commit `b529879`, the work that adds HAR input for real APIs) on sdk-runtime ^1.14.1. Generated from an HTTP Archive of 19 real calls (`contract/dog-ceo.har`). Checked by static analysis (PHPStan at the maximum level) and by reading the recorded answers back through the SDK.
