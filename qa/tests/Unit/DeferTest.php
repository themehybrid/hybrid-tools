<?php

use Hybrid\Tools\Defer\DeferredCallbackCollection;

use function Hybrid\Tools\defer;

// WordPress flushes every output buffer on `shutdown` (default-filters.php), including PHPUnit's own.
beforeEach( fn() => remove_action( 'shutdown', 'wp_ob_end_flush_all', 1 ) );

it( 'keeps every deferred callback in one collection', function () {
    defer( fn() => null );
    defer( fn() => null );

    expect( defer() )->toBeInstanceOf( DeferredCallbackCollection::class )
        ->and( count( defer() ) )->toBe( 2 );
} );

it( 'runs deferred callbacks on the WordPress shutdown hook', function () {
    $ran = [];

    defer( function () use ( &$ran ) { $ran[] = 'first'; } );
    defer( function () use ( &$ran ) { $ran[] = 'second'; } );

    expect( $ran )->toBe( [] );

    do_action( 'shutdown' );

    expect( $ran )->toBe( [ 'first', 'second' ] );
} );

it( 'keeps running deferred callbacks after one throws', function () {
    $ran = [];

    defer( function () { throw new RuntimeException( 'boom' ); } );
    defer( function () use ( &$ran ) { $ran[] = 'after'; } );

    do_action( 'shutdown' );

    expect( $ran )->toBe( [ 'after' ] );
} );
