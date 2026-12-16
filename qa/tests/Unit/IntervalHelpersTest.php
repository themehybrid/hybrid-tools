<?php

use function Hybrid\Tools\days;
use function Hybrid\Tools\hours;
use function Hybrid\Tools\minutes;
use function Hybrid\Tools\seconds;

it( 'keeps the fraction of a fractional interval', function ( callable $helper, float $expected ) {
    expect( $helper( 1.5 )->totalSeconds )->toBe( $expected );
} )->with( [
    'seconds' => [ seconds( ... ), 1.5 ],
    'minutes' => [ minutes( ... ), 90.0 ],
    'hours'   => [ hours( ... ), 5400.0 ],
    'days'    => [ days( ... ), 129600.0 ],
] );
