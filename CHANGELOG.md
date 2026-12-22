# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-22

### Added

- The composer and the rename dialog check the title length before sending it.
- Forum attributes `titleLengthMin` and `titleLengthMax`. Both are `null` when custom lengths are off.

### Changed

- **Breaking:** Requires Flarum 2.0.0 or later, not a beta or release candidate.
- Saving the settings fails if a length is not a whole number from 1 to 1000, or if the maximum is less than the minimum.

### Fixed

- An empty maximum length rejected every title. An empty or invalid setting now uses the default.
- A maximum above 1000 is now treated as 1000, the length of the title column.
- Titles longer than 255 characters could not be saved on PostgreSQL.

## [1.0.0-beta.1] - 2026-05-05

### Changed

- Support for Flarum 2.0 beta.

## [0.1.1] - 2022-02-23

### Changed

- Titles can be up to 1000 characters long.

## [0.1.0] - 2022-01-24

Initial release.

[1.0.0]: https://github.com/datlechin/flarum-title-length/compare/v1.0.0-beta.1...v1.0.0
[1.0.0-beta.1]: https://github.com/datlechin/flarum-title-length/compare/v0.1.1...v1.0.0-beta.1
[0.1.1]: https://github.com/datlechin/flarum-title-length/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/datlechin/flarum-title-length/releases/tag/v0.1.0
