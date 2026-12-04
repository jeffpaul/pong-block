# Changelog

All notable changes to this project will be documented in this file, per [the Keep a Changelog standard](http://keepachangelog.com/), and will adhere to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased] - TBD
### Fixed
- Editor preview now starts when a difficulty is chosen, and responds to the arrow keys and on-screen buttons.
- "Select Game Mode" and game over headings are readable in the editor and with the Light color scheme on the front end.
- Front-end strings can now be translated.
### Changed
- Bumped WordPress "Tested up to" version to 7.2.

## [0.1.2] - 2026-08-19
### Fixed
- Block init no longer fatals when the `build/` directory is missing.
### Changed
- Attribute schema moved into `block.json` with bounds on paddle size, ball speed, and winning score.
- Bumped WordPress "Tested up to" version to 7.1 and "Requires at least" to 6.9.
### Removed
- Unused, empty `render.php`.

## [0.1.1] - 2025-09-19
### Fixed
- WordPress.org assets.

## [0.1.0] - 2025-09-18
### Added
- Initial release to WordPress.org.

[Unreleased]: https://github.com/jeffpaul/pong-block/compare/main...develop
[0.1.2]: https://github.com/jeffpaul/pong-block/compare/0.1.1...0.1.2
[0.1.1]: https://github.com/jeffpaul/pong-block/compare/0.1.0...0.1.1
[0.1.0]: https://github.com/jeffpaul/pong-block/tree/0.1.0
