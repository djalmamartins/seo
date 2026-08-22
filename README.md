# MovesCode SEO

Official SEO metadata component for MovesOS. Requires PHP 8.2 or newer.

## Installation

```bash
composer require movescode/seo:^1.0
```

## Usage

```php
use MovesCode\Seo\Seo;

$seo = new Seo();

echo $seo
    ->openGraph('MovesOS', 'pt_BR', 'website')
    ->twitterCard('@moves', '@moves', 'moves.com.br')
    ->publisher('moves')
    ->facebook('APP_ID')
    ->optimize($title, $description, $url, $image)
    ->render();
```

`optimize()` generates title, description, robots, canonical, Open Graph, Twitter and structured item metadata. All dynamic values are HTML escaped during rendering.

Use `data()` to read or update the current values, `meta()` for a SimpleXML representation and `debug()` for the normalized tag map.

## License

MIT. See [LICENSE](LICENSE).
