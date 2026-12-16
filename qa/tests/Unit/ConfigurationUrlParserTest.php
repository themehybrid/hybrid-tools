<?php

use Hybrid\Tools\ConfigurationUrlParser;

it( 'parses a database URL into connection config', function () {
    $config = ( new ConfigurationUrlParser() )->parseConfiguration( [
        'url' => 'mysql://user:secret@db.example.com:3307/wordpress?charset=utf8mb4',
    ] );

    expect( $config )->toMatchArray( [
        'driver'   => 'mysql',
        'host'     => 'db.example.com',
        'port'     => 3307,
        'username' => 'user',
        'password' => 'secret',
        'database' => 'wordpress',
        'charset'  => 'utf8mb4',
    ] );
} );

it( 'loads the CapsuleManagerTrait', function () {
    expect( trait_exists( \Hybrid\Tools\Traits\CapsuleManagerTrait::class ) )->toBeTrue();
} );
