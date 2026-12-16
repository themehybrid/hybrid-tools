<?php

use Hybrid\Container\Container;
use Hybrid\Tools\Config\Repository;
use Hybrid\Tools\Dumper\HtmlDumper;
use Symfony\Component\VarDumper\VarDumper;

afterEach( function () {
    HtmlDumper::resolveDumpSourceUsing( null );
    VarDumper::setHandler( null );
} );

it( 'adds the source file and line to an HTML dump', function () {
    HtmlDumper::resolveDumpSourceUsing( fn() => [ '/site/theme/inc/demo.php', 'inc/demo.php', 12 ] );
    HtmlDumper::register( '/site/theme', '/site/storage/framework/views' );

    ob_start();
    VarDumper::dump( 'hello' );
    $output = ob_get_clean();

    expect( $output )->toContain( 'inc/demo.php:12' )
        ->and( $output )->toContain( 'hello' );
} );

it( 'resolves the caller of dump() from the backtrace', function () {
    HtmlDumper::register( dirname( __DIR__, 2 ), sys_get_temp_dir() );

    ob_start();
    dump( 'traced' );
    $output = ob_get_clean();

    expect( $output )->toContain( 'DumpSourceTest.php:' );
} );

it( 'links a dump to the editor set in app.editor', function () {
    $previous  = Container::getInstance();
    $container = new Container();
    $container->instance( 'config', new Repository( [ 'app' => [ 'editor' => 'vscode' ] ] ) );
    Container::setInstance( $container );

    try {
        $href = new ReflectionMethod( HtmlDumper::class, 'resolveSourceHref' );

        expect( $href->invoke( new HtmlDumper( '/site', '/site/views' ), '/site/inc/demo.php', 12 ) )
            ->toBe( 'vscode://file//site/inc/demo.php:12' );
    } finally {
        Container::setInstance( $previous );
    }
} );
