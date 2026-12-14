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

    public function emailExiste(string $email): bool
    {
        $query = $this->pdo->prepare("SELECT COUNT(*) FROM `user` WHERE email = :email");
        $query->bindValue(':email', $email, PDO::PARAM_STR);
        $query->execute();

        return (int) $query->fetchColumn() > 0;
    }

    public function pseudoExiste(string $pseudo): bool
    {
        $query = $this->pdo->prepare("SELECT COUNT(*) FROM `user` WHERE pseudo = :pseudo");
        $query->bindValue(':pseudo', $pseudo, PDO::PARAM_STR);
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

    public function updateMotDePasse(int $id, string $hash): void
    {
        $query = $this->pdo->prepare("UPDATE `user` SET mot_de_passe = :mdp WHERE id = :id");
        $query->bindValue(':mdp', $hash, PDO::PARAM_STR);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
    }

    public function delete(int $id): void
    {
        // Son profil étudiant / entreprise part avec lui (ON DELETE CASCADE)
        $query = $this->pdo->prepare("DELETE FROM `user` WHERE id = :id");
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
    }
}
