# Changelog

Notable changes to `crmleaf/esi-calculator`.

Format per [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); versioning
per [Semantic Versioning](https://semver.org/spec/v2.0.0.html) - with one extra
rule this package observes, because it computes statutory figures:

> **Any change that alters a published result is at minimum a minor release**,
> and is listed under `Changed` with the notification, circular or Act section
> that prompted it.

## [Unreleased]

## [1.0.0] - 2026-08-12

### Added

- Initial release. Computes both contributions and applies the rule most software misses: once a contribution period has begun, wages crossing the limit mid-period do not stop the deduction until the period ends.

### Statutory basis

- Employees' State Insurance Act 1948 with regulation 31 of the ESI (General) Regulations 1950: 0.75% employee and 3.25% employer on wages up to ₹21,000, ₹25,000 for an employee with a disability.

[Unreleased]: https://github.com/crmleaf/esi-calculator/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/crmleaf/esi-calculator/releases/tag/v1.0.0
