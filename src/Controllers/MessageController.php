<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\EntrepriseRepository;
use App\Models\FavoriteRepository;
use App\Models\Message;
use App\Models\MessageRepository;
use App\Models\StudentRepository;
use App\Models\User;
use DateTime;

use function App\Helpers\estAdmin;
use function App\Helpers\exigerConnexion;
use function App\Helpers\flash;
use function App\Helpers\redirect;
use function App\Helpers\render;
use function App\Helpers\utilisateurConnecte;

class MessageController
{
    private const LONGUEUR_MAX = 2000;

    private MessageRepository $messages;
    private StudentRepository $students;
    private EntrepriseRepository $entreprises;
    private FavoriteRepository $favoris;

    public function __construct()
    {
        $this->messages = new MessageRepository();
        $this->students = new StudentRepository();
        $this->entreprises = new EntrepriseRepository();
        $this->favoris = new FavoriteRepository();
    }

    public function index(): void
    {
        exigerConnexion();

        if (estAdmin()) {
            $this->toutesConversations();
            return;
        }

        $moi = $this->participant();
        $avecId = (int) ($_GET['avec'] ?? 0);

        $conversations = $moi['role'] === User::ROLE_ENTREPRISE
            ? $this->messages->findConversationsEntreprise($moi['id'])
            : $this->messages->findConversationsEtudiant($moi['id']);

        if ($moi['role'] === User::ROLE_ETUDIANT) {
            foreach ($conversations as $i => $conversation) {
                if (preg_match('/(\d{5})\s+([^,]+)$/u', trim($conversation['sous_titre']), $morceaux)) {
                    $conversations[$i]['sous_titre'] = trim($morceaux[2]) . ' ' . $morceaux[1];
                }
            }
        }

        $actif = null;
        foreach ($conversations as $conversation) {
            if ((int) $conversation['id'] === $avecId) {
                $actif = $conversation;
            }
        }

        if ($avecId > 0 && $actif === null) {
            $student = $moi['role'] === User::ROLE_ENTREPRISE ? $this->students->findById($avecId) : null;

            if ($student === null || $student->isAdmin() || !$student->isDisponible()) {
                redirect('?url=messages');
            }

            $actif = [
                'id' => $student->getId(),
                'nom' => $student->getPseudo(),
                'sous_titre' => $student->getFormation() . ' - ' . $student->getNiveauLabel(),
                'photo' => $student->getPhoto(),
                'disponible' => 1,
                'contenu' => null,
                'date_envoi' => null,
                'expediteur' => null,
            ];
            array_unshift($conversations, $actif);
        }

        $choisie = $actif !== null;

        if ($actif === null && $conversations !== []) {
            $actif = $conversations[0];
        }

        $fil = [];
        if ($actif !== null) {
            $fil = $moi['role'] === User::ROLE_ENTREPRISE
                ? $this->messages->findConversation($moi['id'], (int) $actif['id'])
                : $this->messages->findConversation((int) $actif['id'], $moi['id']);
        }

        $moiEtudiant = $moi['role'] === User::ROLE_ETUDIANT ? $this->students->findById($moi['id']) : null;
        $maPhoto = $moiEtudiant !== null ? $moiEtudiant->getPhoto() : (new EntrepriseRepository())->findById($moi['id'])?->getPhoto();

        render('messages/index', [
            'titre' => 'Messages',
            'role' => $moi['role'],
            'conversations' => $conversations,
            'actif' => $actif,
            'choisie' => $choisie,
            'fil' => $fil,
            'formaterDate' => fn (?string $date): string => $this->formaterDate($date),
            'moiEtudiant' => $moiEtudiant,
            'maPhoto' => $maPhoto,
            'moiNom' => utilisateurConnecte()['pseudo'],
        ]);
    }

    private function toutesConversations(): void
    {
        $entrepriseId = (int) ($_GET['entreprise'] ?? 0);
        $studentId = (int) ($_GET['etudiant'] ?? 0);

        $conversations = [];
        foreach ($this->messages->findToutesConversations() as $ligne) {
            $conversations[] = [
                'id' => $ligne['entreprise_id'] . '-' . $ligne['student_id'],
                'lien' => '?url=messages&entreprise=' . $ligne['entreprise_id'] . '&etudiant=' . $ligne['student_id'],
                'entreprise_id' => (int) $ligne['entreprise_id'],
                'student_id' => (int) $ligne['student_id'],
                'nom' => $ligne['entreprise'] . ' · ' . $ligne['etudiant'],
                'entreprise' => $ligne['entreprise'],
                'etudiant' => $ligne['etudiant'],
                'sous_titre' => 'Conversation avec ' . $ligne['etudiant'],
                'photo' => $ligne['photo_entreprise'],
                'photo_etudiant' => $ligne['photo_etudiant'],
                'certifie' => $ligne['certifie'],
                'contenu' => $ligne['contenu'],
                'date_envoi' => $ligne['date_envoi'],
                'expediteur' => $ligne['expediteur'],
                'auteur' => $ligne['expediteur'] === User::ROLE_ENTREPRISE ? $ligne['entreprise'] : $ligne['etudiant'],
            ];
        }

        $actif = null;
        foreach ($conversations as $conversation) {
            if ($conversation['entreprise_id'] === $entrepriseId && $conversation['student_id'] === $studentId) {
                $actif = $conversation;
            }
        }

        $choisie = $actif !== null;

        if ($actif === null && $conversations !== []) {
            $actif = $conversations[0];
        }

        render('messages/index', [
            'titre' => 'Messages',
            'role' => User::ROLE_ADMIN,
            'conversations' => $conversations,
            'actif' => $actif,
            'choisie' => $choisie,
            'fil' => $actif === null ? [] : $this->messages->findConversation($actif['entreprise_id'], $actif['student_id']),
            'formaterDate' => fn (?string $date): string => $this->formaterDate($date),
            'moiEtudiant' => null,
            'maPhoto' => $actif['photo_etudiant'] ?? null,
            'moiNom' => $actif['etudiant'] ?? '',
        ]);
    }

    public function partager(): void
    {
        $moi = $this->participant();
        $entrepriseId = (int) ($_POST['avec'] ?? 0);

        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
            || $moi['role'] !== User::ROLE_ETUDIANT
            || $this->messages->findConversation($entrepriseId, $moi['id']) === []
        ) {
            redirect('?url=messages');
        }

        $telephone = trim($_POST['telephone'] ?? '');

        if ($telephone !== '' && !preg_match('/^\+?[0-9 .-]{6,20}$/', $telephone)) {
            flash("Le numéro de téléphone n'est pas valide.");
            redirect('?url=messages&avec=' . $entrepriseId);
        }

        $this->students->updateTelephone($moi['id'], $telephone === '' ? null : $telephone);
        $student = $this->students->findById($moi['id']);

        $lignes = [
            'Nom : ' . ucfirst($student->getPrenom()) . ' ' . mb_strtoupper($student->getNom()),
            'Ville : ' . $student->getVille(),
            'E-mail : ' . $student->getEmail(),
        ];

        if ($telephone !== '') {
            $lignes[] = 'Téléphone : ' . $telephone;
        }

        $message = new Message();
        $message->setEntrepriseId($entrepriseId);
        $message->setStudentId($moi['id']);
        $message->setExpediteur(User::ROLE_ETUDIANT);
        $message->setType('coordonnees');
        $message->setContenu(implode("\n", $lignes));

        $this->messages->insert($message);

        flash('Vos coordonnées ont été envoyées.');
        redirect('?url=messages&avec=' . $entrepriseId);
    }

    public function envoyer(): void
    {
        $moi = $this->participant();
        $avecId = (int) ($_POST['avec'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $avecId <= 0) {
            redirect('?url=messages');
        }

        $contenu = trim($_POST['contenu'] ?? '');

        if ($contenu === '' || mb_strlen($contenu) > self::LONGUEUR_MAX) {
            flash('Le message doit contenir entre 1 et ' . self::LONGUEUR_MAX . ' caractères.');
            redirect('?url=messages&avec=' . $avecId);
        }

        $message = new Message();
        $message->setContenu($contenu);
        $message->setExpediteur($moi['role']);

        if ($moi['role'] === User::ROLE_ENTREPRISE) {
            if ($this->students->findById($avecId) === null || $this->students->findById($avecId)->isAdmin()) {
                redirect('?url=messages');
            }

            $message->setEntrepriseId($moi['id']);
            $message->setStudentId($avecId);
        } else {
            if ($this->messages->findConversation($avecId, $moi['id']) === []) {
                redirect('?url=messages');
            }

            $message->setEntrepriseId($avecId);
            $message->setStudentId($moi['id']);
        }

        $this->messages->insert($message);

        redirect('?url=messages&avec=' . $avecId);
    }

    public function favori(): void
    {
        $moi = $this->participant();
        $entrepriseId = (int) ($_POST['avec'] ?? 0);

        if (
            $_SERVER['REQUEST_METHOD'] === 'POST'
            && $moi['role'] === User::ROLE_ETUDIANT
            && $this->messages->findConversation($entrepriseId, $moi['id']) !== []
        ) {
            $this->favoris->basculerEtudiant($moi['id'], $entrepriseId);
        }

        redirect('?url=messages&avec=' . $entrepriseId);
    }

    private function participant(): array
    {
        exigerConnexion();

        $user = utilisateurConnecte();

        $profil = $user['role'] === User::ROLE_ENTREPRISE
            ? $this->entreprises->findByUserId($user['id'])
            : $this->students->findByUserId($user['id']);

        if ($profil === null) {
            redirect('?url=accueil');
        }

        return ['id' => $profil->getId(), 'role' => $user['role']];
    }

    private function formaterDate(?string $date): string
    {
        if ($date === null) {
            return '';
        }

        $moment = new DateTime($date);

        return $moment->format('Y-m-d') === date('Y-m-d') ? $moment->format('H:i') : $moment->format('d/m');
    }
}
