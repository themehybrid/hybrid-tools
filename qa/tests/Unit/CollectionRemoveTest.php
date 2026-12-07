<?php

use Hybrid\Tools\Collection;

it( 'removes the given keys through the deprecated remove()', function () {
    $collection = new Collection( [ 'a' => 1, 'b' => 2, 'c' => 3 ] );
    $notices    = [];

    set_error_handler( function ( $level, $message ) use ( &$notices ) {
        $notices[] = $message;

        return true;
    }, E_USER_DEPRECATED );

    try {
        $collection->remove( [ 'a', 'c' ] );
    } finally {
        restore_error_handler();
    }

    expect( $collection->all() )->toBe( [ 'b' => 2 ] )
        ->and( $notices )->toBe( [ 'Hybrid\Tools\Collection::remove() is deprecated, use Collection::forget().' ] );
} );
