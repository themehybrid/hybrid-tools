<?php

use Hybrid\Tools\Env;

/**
 * Env as it behaves when vlucas/phpdotenv is not installed.
 */
class QaEnvWithoutDotenv extends Env {

    protected static function dotenvAvailable(): bool {
        return false;
    }

    public static function getRepository() {
        throw new Error( 'Class "Dotenv\Repository\RepositoryBuilder" not found' );
    }

}

afterEach( function () {
    unset( $_ENV['QA_ENV_X'], $_SERVER['QA_ENV_X'] );
} );

it( 'reads $_ENV without phpdotenv', function () {
    $_ENV['QA_ENV_X'] = 'value';

    expect( QaEnvWithoutDotenv::get( 'QA_ENV_X' ) )->toBe( 'value' );
} );

it( 'prefers $_SERVER over $_ENV, as the Dotenv adapters do', function () {
    $_ENV['QA_ENV_X']    = 'env';
    $_SERVER['QA_ENV_X'] = 'server';

    expect( QaEnvWithoutDotenv::get( 'QA_ENV_X' ) )->toBe( 'server' )
        ->and( Env::get( 'QA_ENV_X' ) )->toBe( 'server' );
} );

it( 'returns the default for a missing variable', function () {
    expect( QaEnvWithoutDotenv::get( 'QA_ENV_X', 'fallback' ) )->toBe( 'fallback' );
} );

it( 'parses special values the same way with and without phpdotenv', function ( string $raw, mixed $expected ) {
    $_ENV['QA_ENV_X'] = $raw;

    expect( QaEnvWithoutDotenv::get( 'QA_ENV_X', 'default' ) )->toBe( $expected )
        ->and( Env::get( 'QA_ENV_X', 'default' ) )->toBe( $expected );
} )->with( [
    [ 'true', true ],
    [ '(false)', false ],
    [ 'empty', '' ],
    [ '(null)', null ],
    [ '"quoted"', 'quoted' ],
    [ 'plain', 'plain' ],
] );

it( 'getOrFail() throws for a missing variable without phpdotenv', fn() => QaEnvWithoutDotenv::getOrFail( 'QA_ENV_X' ) )
    ->throws( RuntimeException::class, 'Environment variable [QA_ENV_X] has no value.' );

it( 'getOrFail() returns a set variable without phpdotenv', function () {
    $_ENV['QA_ENV_X'] = 'set';

    expect( QaEnvWithoutDotenv::getOrFail( 'QA_ENV_X' ) )->toBe( 'set' );
} );
