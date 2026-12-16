<?php

use Hybrid\Container\Container;
use Hybrid\Tools\Queue\Concerns\ResolvesQueueRoutes;

it( 'reads the connection and queue from the bound queue routes', function () {
    $container = Container::getInstance();
    $previous  = $container->bound( 'queue.routes' ) ? $container->make( 'queue.routes' ) : null;

    $container->instance( 'queue.routes', new class() {
        public function getConnection( $queueable ) {
            return 'action-scheduler';
        }

        public function getQueue( $queueable ) {
            return 'emails';
        }
    } );

    $resolver = new class() {
        use ResolvesQueueRoutes;
    };

    expect( $resolver->resolveConnectionFromQueueRoute( new stdClass() ) )->toBe( 'action-scheduler' )
        ->and( $resolver->resolveQueueFromQueueRoute( new stdClass() ) )->toBe( 'emails' );

    if ( $previous ) {
        $container->instance( 'queue.routes', $previous );
    } else {
        $container->offsetUnset( 'queue.routes' );
    }
} );
