<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use function App\Helpers\hydrate;

class UserRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function findById(int $id): ?User
    {
        $query = $this->pdo->prepare("SELECT * FROM `user` WHERE id = :id");
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : hydrate(User::class, $ligne);
    }

    /** Pour la connexion : on accepte l'email ou le pseudo. */
    public function findByEmailOuPseudo(string $identifiant): ?User
    {
        $query = $this->pdo->prepare("SELECT * FROM `user` WHERE email = :email OR pseudo = :pseudo");
        $query->bindValue(':email', $identifiant, PDO::PARAM_STR);
        $query->bindValue(':pseudo', $identifiant, PDO::PARAM_STR);
        $query->execute();

        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : hydrate(User::class, $ligne);
    }

    /** $saufId : compte à ignorer (le sien, quand on modifie son profil) */
    public function emailExiste(string $email, int $saufId = 0): bool
    {
        $query = $this->pdo->prepare("SELECT COUNT(*) FROM `user` WHERE email = :email AND id <> :sauf_id");
        $query->bindValue(':email', $email, PDO::PARAM_STR);
        $query->bindValue(':sauf_id', $saufId, PDO::PARAM_INT);
        $query->execute();

        return (int) $query->fetchColumn() > 0;
    }

    public function pseudoExiste(string $pseudo, int $saufId = 0): bool
    {
        $query = $this->pdo->prepare("SELECT COUNT(*) FROM `user` WHERE pseudo = :pseudo AND id <> :sauf_id");
        $query->bindValue(':pseudo', $pseudo, PDO::PARAM_STR);
        $query->bindValue(':sauf_id', $saufId, PDO::PARAM_INT);
        $query->execute();

        return (int) $query->fetchColumn() > 0;
    }

    /**
     * Enregistre un nouveau compte et renvoie son id.
     * Le mot de passe doit déjà être hashé (password_hash).
     */
    public function insert(User $user): int
    {
        $sql = "INSERT INTO `user` (nom, prenom, pseudo, email, mot_de_passe, role)
                VALUES (:nom, :prenom, :pseudo, :email, :mot_de_passe, :role)";
        $query = $this->pdo->prepare($sql);
        $query->execute([
            'nom' => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'pseudo' => $user->getPseudo(),
            'email' => $user->getEmail(),
            'mot_de_passe' => $user->getMotDePasse(),
            'role' => $user->getRole(),
        ]);

        $id = (int) $this->pdo->lastInsertId();
        $user->setId($id);

        return $id;
    }

    /** Met à jour l'identité du compte (ni le mot de passe, ni le rôle). */
    public function update(User $user): void
    {
        $query = $this->pdo->prepare(
            "UPDATE `user` SET nom = :nom, prenom = :prenom, pseudo = :pseudo, email = :email WHERE id = :id"
        );
        $query->execute([
            'nom' => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'pseudo' => $user->getPseudo(),
            'email' => $user->getEmail(),
            'id' => $user->getId(),
        ]);
    }

    public function updateMotDePasse(int $id, string $hash): void
    {
        $query = $this->pdo->prepare("UPDATE `user` SET mot_de_passe = :mdp WHERE id = :id");
        $query->bindValue(':mdp', $hash, PDO::PARAM_STR);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
    }

    public function updateMasque(int $id, bool $masque): void
    {
        $query = $this->pdo->prepare("UPDATE `user` SET masque = :masque WHERE id = :id");
        $query->execute(['masque' => $masque ? 1 : 0, 'id' => $id]);
    }

    public function delete(int $id): void
    {
        // Son profil étudiant / entreprise part avec lui (ON DELETE CASCADE)
        $query = $this->pdo->prepare("DELETE FROM `user` WHERE id = :id");
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
    }
}
