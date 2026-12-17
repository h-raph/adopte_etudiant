<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\DemandeVerification;
use App\Models\DemandeVerificationRepository;
use App\Models\EntrepriseRepository;
use App\Models\StudentRepository;
use App\Models\User;
use App\Models\UserRepository;

use function App\Helpers\cheminPieces;
use function App\Helpers\exigerConnexion;
use function App\Helpers\flash;
use function App\Helpers\redirect;
use function App\Helpers\render;
use function App\Helpers\supprimerImage;
use function App\Helpers\supprimerPiece;
use function App\Helpers\utilisateurConnecte;

class AdminController
{
    public const MOTIF_MAX = 254;
    public const DELAIS = [0 => 'Aucun', 1 => '1 jour', 7 => '7 jours', 30 => '30 jours', 90 => '3 mois'];

    private DemandeVerificationRepository $demandes;
    private UserRepository $users;

    public function __construct()
    {
        exigerConnexion();

        $this->users = new UserRepository();
        $moi = $this->users->findById(utilisateurConnecte()['id']);

        if ($moi === null || !$moi->isAdmin()) {
            http_response_code(403);
            flash("Cette page est réservée aux administrateurs.");
            redirect('?url=accueil');
        }

        $this->demandes = new DemandeVerificationRepository();
    }

    public function index(): void
    {
        render('admin/demandes', [
            'titre' => 'Demandes de vérification',
            'enAttente' => $this->demandes->findEnAttente(),
            'traitees' => $this->demandes->findTraitees(),
            'delais' => self::DELAIS,
            'motifMax' => self::MOTIF_MAX,
            'erreurs' => [],
        ]);
    }

    public function piece(): void
    {
        $demande = $this->demandes->findById((int) ($_GET['id'] ?? 0));
        $chemin = $demande === null ? '' : cheminPieces() . basename($demande->getPiece());

        if (!is_file($chemin)) {
            (new HomeController())->notFound();
            return;
        }

        header('Content-Type: ' . mime_content_type($chemin));
        header('Content-Disposition: inline; filename="piece-' . $demande->getId() . '.' . pathinfo($chemin, PATHINFO_EXTENSION) . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($chemin);
    }

    public function accepter(): void
    {
        $demande = $this->demandeEnAttente();

        $this->demandes->accepter($demande->getId());
        (new EntrepriseRepository())->updateCertifie($demande->getEntrepriseId(), true);

        flash($demande->getPseudo() . ' est maintenant une entreprise vérifiée.');
        redirect('?url=admin');
    }

    public function refuser(): void
    {
        $demande = $this->demandeEnAttente();
        $motif = trim($_POST['motif'] ?? '');
        $jours = (int) ($_POST['delai'] ?? 0);

        if ($motif === '' || mb_strlen($motif) > self::MOTIF_MAX) {
            flash('Expliquez le refus en ' . self::MOTIF_MAX . ' caractères maximum.');
            redirect('?url=admin');
        }

        $bloque = array_key_exists($jours, self::DELAIS) && $jours > 0 ? date('Y-m-d H:i:s', strtotime("+$jours days")) : null;
        $this->demandes->refuser($demande->getId(), $motif, $bloque);

        flash('La demande de ' . $demande->getPseudo() . ' a été refusée.');
        redirect('?url=admin');
    }

    public function masquer(): void
    {
        $user = $this->compteCible();
        $this->users->updateMasque($user->getId(), !$user->isMasque());

        flash($user->getPseudo() . ($user->isMasque() ? ' est de nouveau visible.' : ' est maintenant masqué.'));
        redirect($this->retour());
    }

    public function supprimer(): void
    {
        $user = $this->compteCible();

        $student = (new StudentRepository())->findByUserId($user->getId());
        $entreprise = (new EntrepriseRepository())->findByUserId($user->getId());

        $pieces = $entreprise === null ? [] : $this->demandes->findPiecesEntreprise($entreprise->getId());

        $this->users->delete($user->getId());

        if ($student !== null) {
            supprimerImage($student->getPhoto(), 'img/etudiants');
            supprimerImage($student->getBanniere(), 'img/etudiants');
            supprimerImage($student->getProjet(), 'img/projets');
        }
        if ($entreprise !== null) {
            supprimerImage($entreprise->getPhoto(), 'img/entreprises');
        }
        foreach ($pieces as $piece) {
            supprimerPiece($piece);
        }

        flash('Le compte de ' . $user->getPseudo() . ' a été supprimé.');
        redirect(str_starts_with($this->retour(), '?url=mon-profil') ? '?url=etudiants' : $this->retour());
    }

    private function demandeEnAttente(): DemandeVerification
    {
        $demande = $_SERVER['REQUEST_METHOD'] === 'POST' ? $this->demandes->findById((int) ($_POST['id'] ?? 0)) : null;

        if ($demande === null || !$demande->isEnAttente()) {
            flash('Cette demande a déjà été traitée.');
            redirect('?url=admin');
        }

        return $demande;
    }

    private function compteCible(): User
    {
        $user = $_SERVER['REQUEST_METHOD'] === 'POST' ? $this->users->findById((int) ($_POST['user_id'] ?? 0)) : null;

        if ($user === null || $user->isAdmin()) {
            flash('Ce compte ne peut pas être modifié.');
            redirect($this->retour());
        }

        return $user;
    }

    private function retour(): string
    {
        $retour = $_POST['retour'] ?? '';

        return str_starts_with($retour, '?url=') ? $retour : '?url=etudiants';
    }
}
