<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\StudentRepository;

use function App\Helpers\render;
use function App\Helpers\utilisateurConnecte;

class HomeController
{
    private const NOMBRE_PEPITES = 4;

    public function index(): void
    {
        $user = utilisateurConnecte();

        render(
            'home/accueil',
            [
                'titre' => 'Accueil',
                'role' => $user['role'] ?? null,
                'students' => (new StudentRepository())->findAuHasard(self::NOMBRE_PEPITES, $user['id'] ?? 0),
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
