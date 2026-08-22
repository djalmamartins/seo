# MovesCode SEO

Componente oficial de metadados do MovesOS. Gera title, description, canonical, robots, Open Graph, Twitter Card, Facebook e metadados estruturados com escaping seguro.

## Requisitos e instalação

- PHP 8.2+
- SimpleXML

```bash
composer require movescode/seo:^1.0
```

## Uso

```php
use MovesCode\Seo\Seo;

$seo = new Seo();
echo $seo
    ->openGraph('MovesOS', 'pt_BR', 'website')
    ->twitterCard('@moves', '@moves', 'moves.com.br')
    ->publisher('moves', 'autor')
    ->facebook('APP_ID', ['ADMIN_ID'])
    ->optimize(
        'Título da página',
        'Descrição objetiva da página.',
        'https://www.moves.com.br/pagina',
        'https://www.moves.com.br/share.jpg'
    )
    ->render();
```

Todos os métodos de configuração são encadeáveis.

## API

### `optimize()`

```php
optimize(string $title, string $description, string $url, string $image, bool $follow = true): Seo
```

Cria title, description, robots, canonical e versões equivalentes para Open Graph, Twitter e `itemprop`. Use `false` para `noindex, nofollow`.

### `openGraph()`

```php
openGraph(string $siteName, string $locale = 'pt_BR', string $schema = 'article'): Seo
```

Configura `og:type`, `og:site_name` e `og:locale`.

### `twitterCard()`

```php
twitterCard(string $creator, string $site, string $domain, ?string $card = null): Seo
```

O card padrão é `summary_large_image`.

### `publisher()` e `facebook()`

`publisher()` configura autor e publicador. Perfis são convertidos em URLs; URLs completas são preservadas. `facebook()` aceita App ID e IDs administrativos.

### Dados e saída

- `data()`: lê ou atualiza title, descrição, URL e imagem.
- `render()`: devolve tags HTML.
- `meta()`: devolve `SimpleXMLIterator`.
- `debug()`: devolve o mapa normalizado.

```php
$data = $seo->data();
echo $data->title;
$tags = $seo->debug();
$xml = $seo->meta();
```

## Segurança

Conteúdo dinâmico é escapado em UTF-8 durante a renderização. URLs e imagens ainda devem vir de configuração confiável. Não imprima dados brutos no `<head>`.

Veja `exemple/index.php`. Licença MIT.
