# Hybrid Tools

Hybrid Tools is a collection of helper classes and functions for developing plugins and themes.

## Requirements

* PHP 8.3+.
* [Composer](https://getcomposer.org/) for managing PHP dependencies.

## Showing where `dump()` was called

Install the dumper, then register it once when the application has booted:

```bash
composer require --dev symfony/var-dumper
```

```php
$app->booted( fn( $app ) => \Hybrid\Tools\Dumper\Dumper::register( $app->basePath(), $app->storagePath( 'views' ) ) );
```

`dump()` and `dd()` then show the file and line of the call. Set `app.editor` to link the line to your editor in browser output.

## Copyright and License

This project is licensed under the [GNU GPL](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html), version 2 or later.

2008&thinsp;&ndash;&thinsp;2026 &copy; [Theme Hybrid](https://themehybrid.com).

## Third-Party Licenses

Hybrid Tools utilizes code from the illuminate/* package(s).

Repositories:

<https://github.com/illuminate/collections>
<https://github.com/illuminate/conditionable>
<https://github.com/illuminate/macroable>
<https://github.com/illuminate/support>
<https://github.com/illuminate/config>
<https://github.com/illuminate/reflection>

License: MIT License - <https://opensource.org/licenses/MIT>

Copyright (c) Taylor Otwell
