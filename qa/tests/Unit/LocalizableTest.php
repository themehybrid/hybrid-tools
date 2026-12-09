<?php

use Hybrid\Container\Container;
use Hybrid\Tools\Traits\Localizable;

class QaLocaleContainer extends Container {

    public string $locale = 'en_US';

    public function getLocale() {
        return $this->locale;
    }

    public function setLocale( $locale ) {
        $this->locale = $locale;
    }

}

class QaLocalized {

    use Localizable;

}

it( 'runs the callback in the given locale and restores the original', function () {
    $previous  = Container::getInstance();
    $container = Container::setInstance( new QaLocaleContainer() );

    try {
        $seen = ( new QaLocalized() )->withLocale( 'de_DE', fn() => $container->getLocale() );

        expect( $seen )->toBe( 'de_DE' )
            ->and( $container->getLocale() )->toBe( 'en_US' )
            ->and( ( new QaLocalized() )->withLocale( null, fn() => 'same' ) )->toBe( 'same' );
    } finally {
        Container::setInstance( $previous );
    }
} );
