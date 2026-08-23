<?php

require __DIR__ . '/../vendor/autoload.php';

use MovesCode\Seo\Seo;

echo (new Seo())
    ->openGraph('MovesOS', 'pt_BR', 'website')
    ->socialProfiles([
        'instagram' => 'https://www.instagram.com/moves',
        'facebook' => 'https://www.facebook.com/moves',
        'tiktok' => 'https://www.tiktok.com/@moves',
        'google_business' => 'https://www.google.com/maps?cid=SEU_ID'
    ])
    ->organization('Moves', 'https://www.moves.com.br', 'https://www.moves.com.br/logo.png')
    ->facebook('APP_ID', ['ADMIN_ID'])
    ->optimize('Título', 'Descrição', 'https://www.moves.com.br/pagina', 'https://www.moves.com.br/share.jpg')
    ->render();

