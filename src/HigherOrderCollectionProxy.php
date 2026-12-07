<?php

namespace Hybrid\Tools;

/**
 * @template TMethod of string
 * @template TValue
 * @template TCollection of \Hybrid\Tools\Enumerable<array-key, TValue>
 *
 * @mixin TValue
 */
class HigherOrderCollectionProxy {

    /**
     * The collection being operated on.
     *
     * @var TCollection
     */
    protected $collection;

    /**
     * The method being proxied.
     *
     * @var TMethod
     */
    protected $method;

    /**
     * Create a new proxy instance.
     *
     * @param TCollection $collection
     * @param TMethod     $method
     */
    public function __construct( Enumerable $collection, $method ) {
        $this->method     = $method;
        $this->collection = $collection;
    }

    /**
     * Proxy accessing an attribute onto the collection items.
     *
     * @param string $key
     *
     * @return mixed
     */
    public function __get( $key ) {
        return $this->collection->{$this->method}( static fn( $value ) => is_array( $value ) ? $value[ $key ] : $value->{$key} );
    }

    /**
     * Proxy a method call onto the collection items.
     *
     * @param string $method
     * @param array  $parameters
     *
     * @return mixed
     */
    public function __call( $method, $parameters ) {
        return $this->collection->{$this->method}( static fn( $value ) => is_string( $value )
                ? $value::{$method}( ...$parameters )
        : $value->{$method}( ...$parameters ) );
    }

}
