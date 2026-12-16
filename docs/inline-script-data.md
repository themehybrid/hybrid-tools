# Inline script data and plural words

## Passing PHP data to inline JavaScript

`Hybrid\Tools\Js` encodes PHP data so it is safe inside a `<script>` tag. It
prints a JavaScript expression: arrays and objects become `JSON.parse( '...' )`
and strings become quoted strings.

```php
use Hybrid\Tools\Js;

$settings = [ 'endpoint' => rest_url( 'my-plugin/v1' ), 'title' => "Tom's <b>shop</b>" ];
?>
<script>
	const settings = <?php echo Js::from( $settings ); ?>;
</script>
```

`<`, `>`, `&` and quotes are escaped, so a value that contains `</script>`
cannot end the tag early. If the data cannot be encoded, `Js::from()` throws a
`JsonException`.

## Plural and singular words

`Str::plural()` and `Str::singular()` need `doctrine/inflector`. This package
does not install it.

```sh
composer require doctrine/inflector
```

```php
use Hybrid\Tools\Str;

Str::plural( 'child' );
Str::singular( 'children' );
```

Without the library, both methods fail with a "class not found" error for
`Doctrine\Inflector\InflectorFactory`.
