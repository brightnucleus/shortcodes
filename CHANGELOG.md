# Change Log
All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](http://semver.org/).

## Unreleased
### Fixed
- Pass arguments in constructor order when a custom shortcode, attribute parser or UI factory uses different parameter names. Preserve existing named and variadic calls. Adapted from [@jairoprez](https://github.com/jairoprez)'s [#29](https://github.com/brightnucleus/shortcodes/pull/29) for [#28](https://github.com/brightnucleus/shortcodes/issues/28).
- Preserve zero values in the context passed to templates and script localization callbacks.
- Report the type of an invalid factory result when it cannot be converted to a string, so callers receive `FailedToInstantiateObject`.

## [0.4.4] - 2019-01-18
### Changed
- Changed `Shortcode::prepare_context()` to accept a second `$atts` argument.

## [0.4.3] - 2019-01-17
### Added
- Added `Shortcode::prepare_context( array $context ): array` to allow for easy context manipulation in extending classes.

## [0.4.2] - 2019-01-05
### Added
- Added `Shortcode::with_injector()` method to allow for the use of an external injector.

### Changed
- Changed the way `$context` is handled to make it easier to modify from external code, especially a DI.

## [0.4.1] - 2019-01-05
### Added
- Added `Shortcode::add_context()` method.

## [0.4.0] - 2019-01-04
### Changed
- Switched to PHPUnit v6+ and add basic tests.
- Uses `brightnucleus/view` for rendering shortcode views.

### Fixed
- Add missing returns.

## [0.3.2] - 2017-06-03
### Changed
- Added information about the caught exception when instantiation failed.

## [0.3.1] - 2016-11-12
### Changed
- Changed license to MIT.

### Fixed
- Fixed bug with class instantiation.

## [0.3.0] - 2016-11-12
### Changed
- The custom class keys in the Config can now take either fully qualified class name or a callable that acts as a factory.
- Update Composer dependencies.

## [0.2.19] - 2016-08-11
### Fix
- Fix broken `TemplateShortcode::render_view()` method.

## [0.2.18] - 2016-06-20
### Changed
- Removed dependency on `beberlei/assert` package.

## [0.2.17] - 2016-04-18
### Fixed
- Forward inner shortcode `$content` to view.

## [0.2.16] - 2016-04-05
### Changed
- Update Composer dependencies.

## [0.2.15] - 2016-03-26
### Fixed
- Switched `gamjo-template-loader` to release 1.2.0
- Fix code style issue.

## [0.2.14] - 2016-03-22
### Fixed
- Only declare `do_tag()` function if it does not exist already.

## [0.2.13] - 2016-03-22
### Fixed
- Switch `beberlei/assert` back to official branch. Issue [#138](https://github.com/beberlei/assert/issues/138) has been fixed with v2.5.

## [0.2.12] - 2016-03-04
### Fixed
- Pass `$atts` through to view so they can be used in there. Props to @GaryJones.

## [0.2.11] - 2016-03-04
### Fixed
- Switch `beberlei/assert` to own fork until [#138](https://github.com/beberlei/assert/issues/138) has been fixed.

## [0.2.10] - 2016-02-26
### Fixed
- Removed executable bit from files.
- Correctly type-hint closures.
- Added abstract method declarations to `CheckNeedTrait` to ensure that classes using it will provide the necessary methods.
- Bump `brightnucleus/config` requirement to v0.2.4

## [0.2.9] - 2016-02-25
### Added
- Enqueueing of dependencies for a shortcode now falls back to dependencies already registered outside of `DependencyManager`.
- Added `CheckNeedTrait` to deduplicate `is_needed()` method.

### Fixed
- Corrected end-of-line characters for several files.

## [0.2.8] - 2016-02-25
### Fixed
- Use stable version of `brightnucleus/dependencies`.

## [0.2.7] - 2016-02-25
### Changed
- Dependencies are only enqueued if their handles are included in the shortcode's "dependencies" key.

### Fixed
- The `ShortcodeManagerInterface` now reuses `Registerable`.

## [0.2.6] - 2016-02-24
### Added
- `gamajo/TemplateLoader` is being used in a new `TemplatedShortcode` class to let themes override the shortcode's views.

### Fixed
- Let `is_needed` default to `true` so that it can be omited in most cases in the config.

## [0.2.5] - 2016-02-22
### Fixed
- Use shortcode tag getter method to access tag in `Shortcode::do_this()` method.
- Docblock tweaks.

## [0.2.4] - 2016-02-22
### Added
- Added `ShortcodeManagerInterface` to decouple the implementation from the software that uses it.
- Added `do_tag()` function to execute shortcode tags directly. Works with external shortcodes too.
- Added `ShortcodeManagerInterface::do_tag()` method as a convenience access to `do_tag()` function.
- Added `ShortcodeInterface::do_this()` method as a convenience access to `do_tag()` function.

### Fixed
- `init_shortcodes()` is now protected instead of public.

## [0.2.3] - 2016-02-18
### Added
- `ShortcodeManager` now properly manages passing `$context` information to its shortcodes.

### Fixed
- Docblock fixes for `ShortcodeManager::__construct()`.

## [0.2.2] - 2016-02-18
### Fixed
- `DependencyManager` is now optional and you can pass in `null` or omit the argument completely.

## [0.2.1] - 2016-02-18
### Fixed
- Make shortcodes work by fixing the config routing.
- Make shortcode UI work by fixing the config routing.
- Let array_walk always work with references.

## [0.2.0] - 2016-02-18
### Fixed
- Switched to v0.2+ for both `brightnucleus/config` & `brightnucleus/dependencies`.
- Removed `$config_key` from constructor and from `processConfig()`.

## [0.1.2] - 2016-02-17
### Fixed
- Tweak precommit script.
- Updated copyright dates.
- Several typehint tweaks.

## [0.1.1] - 2016-02-17
### Fixed
- Fixed badges in readme.
- Fixed changelog.

## [0.1.0] - 2016-02-17
### Added
- Initial release to GitHub.

[0.4.3]: https://github.com/brightnucleus/shortcodes/compare/v0.4.2...v0.4.3
[0.4.2]: https://github.com/brightnucleus/shortcodes/compare/v0.4.1...v0.4.2
[0.4.1]: https://github.com/brightnucleus/shortcodes/compare/v0.4.0...v0.4.1
[0.4.0]: https://github.com/brightnucleus/shortcodes/compare/v0.3.2...v0.4.0
[0.3.2]: https://github.com/brightnucleus/shortcodes/compare/v0.3.1...v0.3.2
[0.3.1]: https://github.com/brightnucleus/shortcodes/compare/v0.3.0...v0.3.1
[0.3.0]: https://github.com/brightnucleus/shortcodes/compare/v0.2.19...v0.3.0
[0.2.19]: https://github.com/brightnucleus/shortcodes/compare/v0.2.18...v0.2.19
[0.2.18]: https://github.com/brightnucleus/shortcodes/compare/v0.2.17...v0.2.18
[0.2.17]: https://github.com/brightnucleus/shortcodes/compare/v0.2.16...v0.2.17
[0.2.16]: https://github.com/brightnucleus/shortcodes/compare/v0.2.15...v0.2.16
[0.2.15]: https://github.com/brightnucleus/shortcodes/compare/v0.2.14...v0.2.15
[0.2.14]: https://github.com/brightnucleus/shortcodes/compare/v0.2.13...v0.2.14
[0.2.13]: https://github.com/brightnucleus/shortcodes/compare/v0.2.12...v0.2.13
[0.2.12]: https://github.com/brightnucleus/shortcodes/compare/v0.2.11...v0.2.12
[0.2.11]: https://github.com/brightnucleus/shortcodes/compare/v0.2.10...v0.2.11
[0.2.10]: https://github.com/brightnucleus/shortcodes/compare/v0.2.9...v0.2.10
[0.2.9]: https://github.com/brightnucleus/shortcodes/compare/v0.2.8...v0.2.9
[0.2.8]: https://github.com/brightnucleus/shortcodes/compare/v0.2.7...v0.2.8
[0.2.7]: https://github.com/brightnucleus/shortcodes/compare/v0.2.6...v0.2.7
[0.2.6]: https://github.com/brightnucleus/shortcodes/compare/v0.2.5...v0.2.6
[0.2.5]: https://github.com/brightnucleus/shortcodes/compare/v0.2.4...v0.2.5
[0.2.4]: https://github.com/brightnucleus/shortcodes/compare/v0.2.3...v0.2.4
[0.2.3]: https://github.com/brightnucleus/shortcodes/compare/v0.2.2...v0.2.3
[0.2.2]: https://github.com/brightnucleus/shortcodes/compare/v0.2.1...v0.2.2
[0.2.1]: https://github.com/brightnucleus/shortcodes/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/brightnucleus/shortcodes/compare/v0.1.2...v0.2.0
[0.1.2]: https://github.com/brightnucleus/shortcodes/compare/v0.1.1...v0.1.2
[0.1.1]: https://github.com/brightnucleus/shortcodes/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/brightnucleus/shortcodes/compare/v0.0.0...v0.1.0
