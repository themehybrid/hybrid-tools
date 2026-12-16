# Change Log

You can see the changes made via the [commit log](https://github.com/themehybrid/hybrid-tools/commits/master) for the latest release.

## [3.0.0-alpha.1] - 2026-12-16

### Breaking

- **PHP 8.3 is the minimum version.**
  - **You'll notice:** Composer refuses to install on PHP 8.2.
  - **Fix:** run PHP 8.3 or newer.
  - **Why:** Laravel 13, which this release tracks, requires PHP 8.3.
- **A closure passed to `Manager::extend()` now runs bound to the manager.**
  - **You'll notice:** inside the closure, `$this` is the manager, not the class
    that called `extend()`.
  - **Fix:** pass the values the closure needs with `use ( ... )`, or make it a
    `static` closure.
  - **Why:** Laravel 13 binds custom driver closures to the manager so they can
    call its protected methods.
- **`league/commonmark`, `ramsey/uuid`, `symfony/uid` and `vlucas/phpdotenv`
  are no longer installed with this package.** They are listed under
  `suggest`.
  - **You'll notice:** `Str::markdown()`, `Str::inlineMarkdown()` and the
    `Stringable` versions fail with "Class ... not found" without
    commonmark; `Str::uuid()`, `Str::uuid7()` and the `uuid()` data helper
    without ramsey/uuid; `Str::ulid()` and the `ulid()` data helper without
    symfony/uid. Without phpdotenv no `.env` file is loaded, and
    `Env::getRepository()` and `Env::extend()` adapters are unavailable.
  - **Fix:** `composer require` the libraries you use.
  - **Why:** most themes and plugins use none of them, and each one adds code
    that every scoped copy ships.

### Added

- `Hybrid\Tools\ConfigurationUrlParser` (with the `ParsesSqlServerConfigurationUrls` and
  `CapsuleManagerTrait` traits) is new. It turns a `url` connection setting such as
  `mysql://user:pass@host:3307/db` into driver, host, port and credentials.
  hybrid-database uses it.
- `Hybrid\Tools\Testing\Fakes\Fake` and the `MatchesProperties` trait. The
  test fakes in hybrid-bus, hybrid-queue, hybrid-mail and
  hybrid-notifications build on them.
- `Hybrid\Tools\Queue\Concerns\ResolvesQueueRoutes`: the bus, queue,
  broadcasting and notification dispatchers read a job's default connection and
  queue through it. It needs hybrid-queue unless `queue.routes` is bound.
- `Hybrid\Tools\Traits\Localizable::withLocale()` runs a callback in another
  locale and switches back afterwards. Mailables and notifications use it.
- `Hybrid\Tools\Js` turns PHP data into a JavaScript value you can print inside
  an inline `<script>` tag. It escapes `<`, `>`, `&`, `'` and `"`, so the data
  cannot close the tag. Use `Js::from( $data )`.
- `Hybrid\Tools\EncodedHtmlString` is new. `e()` now encodes through it and
  returns the same string as before.
- `Hybrid\Tools\Pluralizer` is new. `Str::plural()` and `Str::singular()` use
  it. It needs `doctrine/inflector`: run `composer require doctrine/inflector`.
- new classes for code that ports Laravel 13 features: `BinaryCodec`,
  `NamespacedItemResolver`, `UndefinedValue`, `Traits\ReadsClassAttributes` and
  `Exceptions\MathException`
- `Hybrid\Tools\Dumper\Dumper::register( string $basePath, string $compiledViewPath )`
  makes `dump()` and `dd()` show the file and line of the call. It uses `CliDumper` when
  `PHP_SAPI` is `cli` or `phpdbg`, and `HtmlDumper` otherwise. `HtmlDumper` also links the
  line to the editor set in the `app.editor` config. It does nothing without
  `symfony/var-dumper`. `symfony/console` is suggested, because `CliDumper` writes through it.

### Changed

- sync with https://github.com/laravel/framework/releases/tag/v13.45.0
- `Env::get()`, `Env::getOrFail()` and the `env()` helper work without
  phpdotenv: they read `$_SERVER`, then `$_ENV`, then `getenv()` when putenv is
  enabled, and parse `true`, `false`, `empty`, `null` and quoted values as
  before
- add `RebindsCallbacksToSelf`, which `Manager` and `MultipleInstanceManager`
  now use
- `seconds()`, `minutes()`, `hours()` and `days()` keep the fraction of a
  fractional value: `minutes( 1.5 )` is 90 seconds, not 60

### Fixed

- `Str::plural()` and `Str::singular()` failed with `Class "Hybrid\Tools\Pluralizer"
  not found`, because the package did not include that class. It now does. Both
  methods work once you run `composer require doctrine/inflector`.
- `defer()` callbacks now run. Before, each call stored its callback in a new
  collection and nothing ever ran them. They now run on the WordPress `shutdown`
  hook, and one that throws is reported without stopping the rest
- `Collection::remove()` called `this->forget()` without the `$`, a fatal error

### Removed

- remove `symfony/polyfill-php83`, which PHP 8.3, the minimum version, makes
  redundant

## [2.0.6] - 2026-10-22

### Added

- add `Config\Loader`, which loads a directory of config files into the `config`
  repository under a namespace
  - a file's key comes from its path: `site/footer/legal.php` becomes `site.footer.legal`
  - loading into a namespace that already holds values merges over them: string-keyed
    arrays merge recursively, lists and scalars replace
- add `Config\PackageConfig`, a per-package reader for namespaced config
  - `get()` returns a stored Closure as is; `value()` calls it
- add `WordPress\AdminNotices`, a queue of admin notices stored in an option and
  dismissed through a nonced link
  - each `add()` and `remove()` saves immediately, so concurrent requests cannot
    overwrite each other's queue
  - notices render only for users with the given capability and, optionally, only
    on the given screens
  - a dismiss request for a notice with no registered renderer is ignored
- add `docs/config.md` and `docs/admin-notices.md`
- add a Pest test suite in `qa/`, a separate Composer project because Pest 5 needs
  PHP 8.4; run with `composer test`

### Removed

- remove `symfony/polyfill-php82`, which PHP 8.2, the minimum version, makes redundant

## [2.0.5] - 2026-08-05

### Added

- add `WordPress\SvgSupport` class for SVG media integration: enables SVG uploads,
  sanitizes them on upload, and fixes dimensions, admin previews, and srcset handling
  in the media library
  - `SvgSupport::sanitize()` fails closed by default, returning `null` so that no SVG is
    accepted until a subclass supplies a sanitizer implementation
  - `SvgSupport` handles gzip-compressed `.svgz` files, decoding before sanitization and
    re-encoding afterwards
  - SVG uploads are permitted only on the media, post, and site editor screens, and the
    mime type is removed again once the upload completes
- add `docs/svg-support.md` covering sanitizer implementation, permissions, and media library behavior
- add `docs/wp-context.md` covering available contexts, early detection and correction, and forcing

### Fixed

- fix `WordPress\WPContext`
  - duplicate action hook keys that silently dropped the `rest`
    and `backoffice` context corrections
  - reporting the site editor as the block editor on `current_screen`
  - running site editor detection during installation, which could
    call `get_option()` before the database is available

## [2.0.4] - 2026-06-02

### Changed

- sync with https://github.com/illuminate/support/releases/tag/v12.58.0
- sync with https://github.com/illuminate/collections/releases/tag/v12.58.0
- sync with https://github.com/illuminate/conditionable/releases/tag/v12.58.0
- sync with https://github.com/illuminate/macroable/releases/tag/v12.58.0
- sync with https://github.com/illuminate/config/releases/tag/v12.58.0
- sync with https://github.com/illuminate/reflection/releases/tag/v12.58.0
- Add composer sort-packages configuration
- Update copyright date
- Update lint php
- Requires PHP 8.2 as minimum version

## [2.0.3] - 2024-08-01

### Changed

- sync with https://github.com/illuminate/support/releases/tag/v11.18.1
- sync with https://github.com/illuminate/collections/releases/tag/v11.18.1
- sync with https://github.com/illuminate/conditionable/releases/tag/v11.18.1
- sync with https://github.com/illuminate/config/releases/tag/v11.18.1
- sync with https://github.com/illuminate/macroable/releases/tag/v11.18.1
- Add composer minimum-stability to "dev"
- Add composer prefer-stable to true
- Add composer sort-packages configuration
- Update copyright date
- Update lint php

## [2.0.2] - 2024-06-11

### Changed

- fixed typo and performed PHP linting

## [2.0.1] - 2023-11-07

### Changed

- sync with https://github.com/illuminate/collections/releases/tag/v10.25.1
- sync with https://github.com/illuminate/support/releases/tag/v10.25.1
- add `with` helper function
- add `Benchmark` class
- add `AccessiblePrivateMethods` trait class for WordPress filters & actions use with private methods
- add `maybe_define_constant`, `get_child_theme_file_path`, `get_child_theme_file_uri` WordPress helper functions

## [2.0.0] - 2023-08-23

### Changed

- fix typo

## [2.0.0-beta.4] - 2023-08-03

- lint php files

## [2.0.0-beta.3] - 2023-06-13

### Changed

- composer ramsey/uuid make version generic, so could target specific version in root composer, using ^4 allows for specifying lower version in theme's composer.json for PHP v7.4 compatibility

## [2.0.0-beta.2] - 2023-06-08

### Changed

- composer move `vlucas/phpdotenv` to require packages

## [2.0.0-beta.1] - 2023-02-22

### Changed

- Add back deprecated second param to `Hybrid\Tools\Collection::add()` for legacy support
- Add `str` helper function

## [2.0.0.alpha.1] - 2023-02-01

### Added / Changed

- Collections: [v9.24.0](https://github.com/illuminate/collections/tree/v9.24.0)
	- Traits\EnumeratesValues.php
	- Arr
	- Collection
	- Enumerable
	- HigherOrderCollectionProxy
	- ItemNotFoundException
	- LazyCollection
	- MultipleItemsFoundException
- Conditionable: [v9.24.0](https://github.com/illuminate/conditionable/tree/v9.24.0)
	- Traits\Conditionable
	- HigherOrderWhenProxy
- Macroable: [v9.24.0](https://github.com/illuminate/macroable/tree/v9.24.0)
	- Traits\Macroable
- Support: [v9.24.0](https://github.com/illuminate/support/tree/v9.24.0)
	- Facades\Config
	- Facades\Date
	- Traits\ForwardsCalls
	- Traits\ReflectsClosures
	- Traits\Tappable
	- Carbon
	- DateFactory
	- Env
	- Fluent
	- HigherOrderTapProxy
	- HtmlString
	- InteractsWithTime
	- Reflector
	- Str
	- Stringable
- Config: [v9.24.0](https://github.com/illuminate/config/tree/v9.24.0)
	- Config\Repository

## [1.0.1] - 2023-08-03

### Changed

- lint php files
- lint composer.json
- replace references to urls from http to https
- bump php version req from 5.6 -> 7.4
- update copyright date
- update copyright author


## [1.0.0] - 2021-08-01

### Added

- Launch.  Everything's new!
