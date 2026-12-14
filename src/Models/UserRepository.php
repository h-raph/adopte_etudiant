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
        $query = $this->pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id");
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : hydrate(User::class, $ligne);
    }

    public function findByEmail(string $email): ?User
    {
        $query = $this->pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $query->bindValue(':email', $email, PDO::PARAM_STR);
        $query->execute();

        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : hydrate(User::class, $ligne);
    }

    public function emailExiste(string $email): bool
    {
        $query = $this->pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE email = :email");
        $query->bindValue(':email', $email, PDO::PARAM_STR);
        $query->execute();

        return (int) $query->fetchColumn() > 0;
    }

    /**
     * Enregistre un nouvel utilisateur et renvoie son id.
     * Le mot de passe doit déjà être hashé (password_hash).
     */
    public function insert(User $user): int
    {
        $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (:nom, :email, :mot_de_passe)";
        $query = $this->pdo->prepare($sql);
        $query->execute([
            'nom' => $user->getNom(),
            'email' => $user->getEmail(),
            'mot_de_passe' => $user->getMotDePasse(),
        ]);

        $id = (int) $this->pdo->lastInsertId();
        $user->setId($id);

        return $id;
    }

    public function updateMotDePasse(int $id, string $hash): void
    {
        $query = $this->pdo->prepare("UPDATE utilisateurs SET mot_de_passe = :mdp WHERE id = :id");
        $query->bindValue(':mdp', $hash, PDO::PARAM_STR);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
    }

    public function delete(int $id): void
    {
        // Ses favoris partent avec lui (ON DELETE CASCADE dans le SQL)
        $query = $this->pdo->prepare("DELETE FROM utilisateurs WHERE id = :id");
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
    }
}
