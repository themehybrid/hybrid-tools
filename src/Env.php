<?php

namespace Hybrid\Tools;

use Closure;
use Dotenv\Repository\Adapter\PutenvAdapter;
use Dotenv\Repository\RepositoryBuilder;
use Hybrid\Filesystem\Filesystem;
use PhpOption\Option;
use RuntimeException;

class Env {
    /**
     * Indicates if the putenv adapter is enabled.
     *
     * @var bool
     */
    protected static $putenv = true;

    /**
     * The environment repository instance.
     *
     * @var \Dotenv\Repository\RepositoryInterface|null
     */
    protected static $repository;

    /**
     * The list of custom adapters for loading environment variables.
     *
     * @var array<Closure>
     */
    protected static $customAdapters = [];

    /**
     * Enable the putenv adapter.
     *
     * @return void
     */
    public static function enablePutenv() {
        static::$putenv     = true;
        static::$repository = null;
    }

    /**
     * Disable the putenv adapter.
     *
     * @return void
     */
    public static function disablePutenv() {
        static::$putenv     = false;
        static::$repository = null;
    }

    /**
     * Register a custom adapter creator Closure.
     */
    public static function extend( Closure $callback, ?string $name = null ): void {
        if ( ! is_null( $name ) ) {
            static::$customAdapters[ $name ] = $callback;
        } else {
            static::$customAdapters[] = $callback;
        }

        static::$repository = null;
    }

    /**
     * Get the environment repository instance.
     *
     * @return \Dotenv\Repository\RepositoryInterface
     */
    public static function getRepository() {
        if ( null === static::$repository ) {
            $builder = RepositoryBuilder::createWithDefaultAdapters();

            if ( static::$putenv ) {
                $builder = $builder->addAdapter( PutenvAdapter::class );
            }

            foreach ( static::$customAdapters as $adapter ) {
                $builder = $builder->addAdapter( $adapter() );
            }

            static::$repository = $builder->immutable()->make();
        }

        return static::$repository;
    }

    /**
     * Get the value of an environment variable.
     *
     * @param string $key
     * @param mixed  $default
     *
     * @return mixed
     */
    public static function get( $key, $default = null ) {
        $value = static::rawValue( $key );

        return null === $value ? value( $default ) : static::parseValue( $value );
    }

    /**
     * Get the value of a required environment variable.
     *
     * @param string $key
     *
     * @return mixed
     *
     * @throws \RuntimeException
     */
    public static function getOrFail( $key ) {
        $value = static::rawValue( $key );

        if ( null === $value ) {
            throw new RuntimeException( "Environment variable [$key] has no value." );
        }

        return static::parseValue( $value );
    }

    /**
     * Write an array of key-value pairs to the environment file.
     *
     * @param array<string, mixed> $variables
     * @param string               $pathToFile
     * @param bool                 $overwrite
     *
     * @throws \RuntimeException
     * @throws \Hybrid\Contracts\Filesystem\FileNotFoundException
     */
    public static function writeVariables( array $variables, string $pathToFile, bool $overwrite = false ): void {
        $filesystem = new Filesystem;

        if ( $filesystem->missing( $pathToFile ) ) {
            throw new RuntimeException( "The file [{$pathToFile}] does not exist." );
        }

        $lines = explode( PHP_EOL, $filesystem->get( $pathToFile ) );

        foreach ( $variables as $key => $value ) {
            $lines = self::addVariableToEnvContents( $key, $value, $lines, $overwrite );
        }

        $filesystem->put( $pathToFile, implode( PHP_EOL, $lines ) );
    }

    /**
     * Write a single key-value pair to the environment file.
     *
     * @param string $key
     * @param mixed  $value
     * @param string $pathToFile
     * @param bool   $overwrite
     *
     * @throws \RuntimeException
     * @throws \Hybrid\Contracts\Filesystem\FileNotFoundException
     */
    public static function writeVariable( string $key, mixed $value, string $pathToFile, bool $overwrite = false ): void {
        $filesystem = new Filesystem;

        if ( $filesystem->missing( $pathToFile ) ) {
            throw new RuntimeException( "The file [{$pathToFile}] does not exist." );
        }

        $envContent = $filesystem->get( $pathToFile );

        $lines = explode( PHP_EOL, $envContent );
        $lines = self::addVariableToEnvContents( $key, $value, $lines, $overwrite );

        $filesystem->put( $pathToFile, implode( PHP_EOL, $lines ) );
    }

    /**
     * Add a variable to the environment file contents.
     *
     * @param string             $key
     * @param mixed              $value
     * @param array<int, string> $envLines
     * @param bool               $overwrite
     *
     * @return array<int, string>
     */
    protected static function addVariableToEnvContents(
        string $key,
        mixed $value,
        array $envLines,
        bool $overwrite
    ): array {
        $prefix          = explode( '_', $key )[0] . '_';
        $lastPrefixIndex = -1;

        $shouldQuote = preg_match('/^[a-zA-Z0-9]+$/', $value) === 0;

        $lineToAddVariations = [
            $key . '=' . ( is_string( $value ) ? self::prepareQuotedValue( $value ) : $value ),
            $key . '=' . $value,
        ];

        $lineToAdd = $shouldQuote ? $lineToAddVariations[0] : $lineToAddVariations[1];

        if ( '' === $value ) {
            $lineToAdd = $key . '=';
        }

        foreach ( $envLines as $index => $line ) {
            if ( str_starts_with( $line, $prefix ) ) {
                $lastPrefixIndex = $index;
            }

            if ( in_array( $line, $lineToAddVariations ) ) {
                // This exact line already exists, so we don't need to add it again.
                return $envLines;
            }

            if ( $key . '=' === $line ) {
                // If the value is empty, we can replace it with the new value.
                $envLines[ $index ] = $lineToAdd;

                return $envLines;
            }

            if ( str_starts_with( $line, $key . '=' ) ) {
                if ( ! $overwrite ) {
                    return $envLines;
                }

                $envLines[ $index ] = $lineToAdd;

                return $envLines;
            }
        }

        if ( -1 === $lastPrefixIndex ) {
            if ( count( $envLines ) && $envLines[ count( $envLines ) - 1 ] !== '' ) {
                $envLines[] = '';
            }

            return array_merge( $envLines, [ $lineToAdd ] );
        }

        return array_merge(
            array_slice( $envLines, 0, $lastPrefixIndex + 1 ),
            [ $lineToAdd ],
            array_slice( $envLines, $lastPrefixIndex + 1 )
        );
    }

    /**
     * Get the possible option for this environment variable.
     *
     * @param string $key
     *
     * @return \PhpOption\Option|\PhpOption\Some
     */
    protected static function getOption( $key ) {
        return Option::fromValue( static::rawValue( $key ) )
            ->map( fn( $value ) => static::parseValue( $value ) );
    }

    /**
     * Determine if vlucas/phpdotenv is installed.
     */
    protected static function dotenvAvailable(): bool {
        return class_exists( RepositoryBuilder::class );
    }

    /**
     * Get the raw string value of an environment variable, or null when it is not set.
     *
     * Without phpdotenv this reads $_SERVER, then $_ENV, then getenv() when
     * putenv is enabled: the same order as phpdotenv's default adapters.
     *
     * @param string $key
     */
    protected static function rawValue( $key ): ?string {
        if ( static::dotenvAvailable() ) {
            return static::getRepository()->get( $key );
        }

        foreach ( [ $_SERVER, $_ENV ] as $source ) {
            if ( array_key_exists( $key, $source ) && is_scalar( $source[ $key ] ) ) {
                return match ( $source[ $key ] ) {
                    true => 'true',
                    false => 'false',
                    default => (string) $source[ $key ],
                };
            }
        }

        if ( static::$putenv && is_string( $value = getenv( $key ) ) ) {
            return $value;
        }

        return null;
    }

    /**
     * Turn the special strings true, false, empty and null into values, and strip quotes.
     *
     * @param string $value
     *
     * @return mixed
     */
    protected static function parseValue( string $value ) {
        switch ( strtolower( $value ) ) {
            case 'true':
            case '(true)':
                return true;
            case 'false':
            case '(false)':
                return false;
            case 'empty':
            case '(empty)':
                return '';
            case 'null':
            case '(null)':
                return null;
        }

        if ( preg_match( '/\A([\'"])(.*)\1\z/', $value, $matches ) ) {
            return $matches[2];
        }

        return $value;
    }

    /**
     * Wrap a string in quotes, choosing double or single quotes.
     *
     * @param string $input
     *
     * @return string
     */
    protected static function prepareQuotedValue( string $input ) {
        return str_contains( $input, '"' )
            ? "'" . self::addSlashesExceptFor( $input, [ '"' ] ) . "'"
            : '"' . self::addSlashesExceptFor( $input, [ "'" ] ) . '"';
    }

    /**
     * Escape a string using addslashes, excluding the specified characters from being escaped.
     *
     * @param string        $value
     * @param array<string> $except
     *
     * @return string
     */
    protected static function addSlashesExceptFor( string $value, array $except = [] ) {
        $escaped = addslashes( $value );

        foreach ( $except as $character ) {
            $escaped = str_replace( '\\' . $character, $character, $escaped );
        }

        return $escaped;
    }
}
