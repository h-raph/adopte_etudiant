<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\EntrepriseRepository;
use App\Models\UserRepository;

use function App\Helpers\estAdmin;
use function App\Helpers\redirect;
use function App\Helpers\render;
use function App\Helpers\utilisateurConnecte;

class EntrepriseController
{
    /** Page publique d'une entreprise : ?url=entreprise&id=… */
    public function profil(): void
    {
        $entreprise = (new EntrepriseRepository())->findById((int) ($_GET['id'] ?? 0));

        if ($entreprise === null) {
            (new HomeController())->notFound();
            return;
        }

        if ($entreprise->getUserId() === (utilisateurConnecte()['id'] ?? null)) {
            redirect('?url=mon-profil');
        }

        if (estAdmin()) {
            redirect('?url=mon-profil&compte=' . $entreprise->getUserId());
        }

        $user = (new UserRepository())->findById($entreprise->getUserId());

        if ($user->isMasque()) {
            (new HomeController())->notFound();
            return;
        }

        render('users/profil-entreprise', [
            'titre' => $user->getPseudo(),
            'user' => $user,
            'entreprise' => $entreprise,
            'estMoi' => false,
        ]);
    }
}
