<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\DemandeVerificationRepository;
use App\Models\Entreprise;
use App\Models\EntrepriseRepository;
use App\Models\User;

use function App\Helpers\enregistrerPiece;
use function App\Helpers\erreurFichier;
use function App\Helpers\exigerRole;
use function App\Helpers\fichierEnvoye;
use function App\Helpers\flash;
use function App\Helpers\redirect;
use function App\Helpers\render;
use function App\Helpers\utilisateurConnecte;

use const App\Helpers\TYPES_PIECE;

class VerificationController
{
    public const MESSAGE_MAX = 254;

    private DemandeVerificationRepository $demandes;
    private Entreprise $entreprise;

    public function __construct()
    {
        exigerRole(User::ROLE_ENTREPRISE);

        $entreprise = (new EntrepriseRepository())->findByUserId(utilisateurConnecte()['id']);
        if ($entreprise === null) {
            redirect('?url=accueil');
        }

        $this->entreprise = $entreprise;
        $this->demandes = new DemandeVerificationRepository();
    }

    public function index(): void
    {
        $derniere = $this->demandes->findDerniere($this->entreprise->getId());
        $saisie = ['message' => ''];
        $erreurs = [];

        $peutDemander = !$this->entreprise->isCertifie()
            && ($derniere === null || (!$derniere->isEnAttente() && !$derniere->isBloquee()));

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $peutDemander) {
            $saisie['message'] = trim($_POST['message'] ?? '');

            if ($saisie['message'] === '') {
                $erreurs[] = 'Expliquez en quelques mots pourquoi vous demandez la vérification.';
            } elseif (mb_strlen($saisie['message']) > self::MESSAGE_MAX) {
                $erreurs[] = 'Le message ne doit pas dépasser ' . self::MESSAGE_MAX . ' caractères.';
            }

            if (!fichierEnvoye('piece')) {
                $erreurs[] = 'Ajoutez une pièce justificative (Kbis, facture, attestation…).';
            } elseif (($erreur = erreurFichier('piece', TYPES_PIECE)) !== null) {
                $erreurs[] = $erreur;
            }

            if ($erreurs === []) {
                $this->demandes->insert($this->entreprise->getId(), $saisie['message'], enregistrerPiece('piece'));
                flash('Votre demande de vérification a bien été envoyée.');
                redirect('?url=verification');
            }
        }

        render('users/verification', [
            'titre' => 'Vérification',
            'entreprise' => $this->entreprise,
            'derniere' => $derniere,
            'peutDemander' => $peutDemander,
            'saisie' => $saisie,
            'erreurs' => $erreurs,
            'messageMax' => self::MESSAGE_MAX,
        ]);
    }
}
