<?php

declare(strict_types=1);

namespace App\Controllers;

use function App\Helpers\render;

class HomeController
{
    public function index(): void
    {
        render(
            'home/accueil',
            [
                'titre' => 'Accueil'
            ]
        );
    }

    public function notFound(): void
    {
        http_response_code(404);
        render(
            'home/404',
            [
                'titre' => 'Page introuvable'
            ]
        );
    }
}
