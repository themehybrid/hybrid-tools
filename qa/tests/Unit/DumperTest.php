<?php

use Hybrid\Tools\Dumper\CliDumper;
use Hybrid\Tools\Dumper\Dumper;
use Symfony\Component\VarDumper\VarDumper;

afterEach( function () {
    VarDumper::setHandler( null );
} );

it( 'registers the CLI dumper on the command line', function () {
    Dumper::register( '/site/theme', '/site/storage/views' );

    $handler = VarDumper::setHandler( null );
    $used    = ( new ReflectionFunction( $handler ) )->getClosureUsedVariables();

    expect( $used['dumper'] ?? null )->toBeInstanceOf( CliDumper::class );
} );

it( 'does nothing without symfony/var-dumper', function () {
    $autoload = dirname( __DIR__, 2 ) . '/vendor/autoload.php';
    $script   = tempnam( sys_get_temp_dir(), 'dumper' ) . '.php';

    // Load the project, then hide every Symfony VarDumper class from the autoloader.
    file_put_contents( $script, '<?php
require ' . var_export( $autoload, true ) . ';
$loaders = spl_autoload_functions();
foreach ( $loaders as $loader ) {
    spl_autoload_unregister( $loader );
}
spl_autoload_register( function ( $class ) use ( $loaders ) {
    if ( str_starts_with( $class, "Symfony\\\\Component\\\\VarDumper\\\\" ) ) {
        return;
    }
    foreach ( $loaders as $loader ) {
        $loader( $class );
    }
} );
var_export( class_exists( "Symfony\\\\Component\\\\VarDumper\\\\VarDumper" ) );
\\Hybrid\\Tools\\Dumper\\Dumper::register( "/site/theme", "/site/storage/views" );
echo " ok";
' );

    exec( escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( $script ) . ' 2>&1', $output, $code );
    unlink( $script );

    expect( $code )->toBe( 0 )
        ->and( implode( "\n", $output ) )->toBe( 'false ok' );
} );
