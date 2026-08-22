<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use MovesCode\Seo\Seo;

$seo = new Seo();

echo $seo
    ->openGraph('MovesOS', 'pt_BR', 'website')
    ->twitterCard('@moves', '@moves', 'moves.com.br')
    ->publisher('moves')
    ->optimize(
        'MovesOS',
        'Plataforma digital MovesOS',
        'https://www.moves.com.br',
        'https://www.moves.com.br/share.jpg'
    )
    ->render();
