<?php

use Hybrid\Tools\BinaryCodec;
use Hybrid\Tools\EncodedHtmlString;
use Hybrid\Tools\Exceptions\MathException;
use Hybrid\Tools\Js;
use Hybrid\Tools\NamespacedItemResolver;
use Hybrid\Tools\Str;
use Hybrid\Tools\Traits\ReadsClassAttributes;
use Hybrid\Tools\UndefinedValue;

#[Attribute]
class InventoryPortsMarker {

    public function __construct( public string $name ) {}

}

#[InventoryPortsMarker( 'found' )]
class InventoryPortsSubject {

    use ReadsClassAttributes;

}

it( 'pluralises and singularises through Pluralizer', function () {
    expect( Str::plural( 'post' ) )->toBe( 'posts' )
        ->and( Str::singular( 'posts' ) )->toBe( 'post' );
} );

it( 'encodes data for an inline script without closing the tag', function () {
    expect( (string) Js::from( [ 'a' => '</script>' ] ) )->not->toContain( '</script>' );
} );

it( 'encodes through EncodedHtmlString in e()', function () {
    expect( \Hybrid\Tools\e( '<b>' ) )->toBe( '&lt;b&gt;' )
        ->and( ( new EncodedHtmlString( '<b>' ) )->toHtml() )->toBe( '&lt;b&gt;' );
} );

it( 'round-trips a UUID through BinaryCodec', function () {
    $uuid = '9b2c2a52-6d2e-4f3a-9a1e-1c2d3e4f5a6b';

    expect( BinaryCodec::decode( BinaryCodec::encode( $uuid, 'uuid' ), 'uuid' ) )->toBe( $uuid );
} );

it( 'parses namespaced keys', function () {
    expect( ( new NamespacedItemResolver() )->parseKey( 'pkg::group.item' ) )->toBe( [ 'pkg', 'group', 'item' ] );
} );

it( 'reads class attributes', function () {
    $subject = new class() {

        use ReadsClassAttributes;

        public function read( object $target, string $attribute ) {
            return $this->getAttributeValue( $target, $attribute, 'name' );
        }

    };

    expect( $subject->read( new InventoryPortsSubject(), InventoryPortsMarker::class ) )->toBe( 'found' );
} );

it( 'has UndefinedValue and MathException', function () {
    expect( new UndefinedValue() )->toBeInstanceOf( UndefinedValue::class )
        ->and( new MathException( 'x' ) )->toBeInstanceOf( Throwable::class );
} );
