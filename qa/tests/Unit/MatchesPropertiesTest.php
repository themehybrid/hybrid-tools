<?php

use Hybrid\Tools\Testing\Fakes\Fake;
use Hybrid\Tools\Testing\Fakes\MatchesProperties;

it( 'turns a property array into a truth test', function () {
    $fake = new class() implements Fake {

        use MatchesProperties;

        public function test( $callback ) {
            return $this->resolveTruthTest( $callback );
        }
    };

    $test = $fake->test( [ 'id' => 5 ] );

    expect( $test( (object) [ 'id' => 5 ] ) )->toBeTrue()
        ->and( $test( (object) [ 'id' => 6 ] ) )->toBeFalse()
        ->and( $test( (object) [] ) )->toBeFalse();
} );
