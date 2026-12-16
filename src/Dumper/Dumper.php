<?php

namespace Hybrid\Tools\Dumper;

use Symfony\Component\VarDumper\VarDumper;

/**
 * Makes dump() and dd() show the file and line they were called from.
 */
class Dumper {

    /**
     * Register the command-line dumper on the command line and the HTML dumper
     * everywhere else. Does nothing when symfony/var-dumper is not installed.
     *
     * @param string $basePath         Project folder, trimmed from the shown paths.
     * @param string $compiledViewPath Folder of compiled Blade views.
     */
    public static function register( string $basePath, string $compiledViewPath ): void {
        if ( ! class_exists( VarDumper::class ) ) {
            return;
        }

        in_array( PHP_SAPI, [ 'cli', 'phpdbg' ], true )
            ? CliDumper::register( $basePath, $compiledViewPath )
            : HtmlDumper::register( $basePath, $compiledViewPath );
    }

}
