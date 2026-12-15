<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use function App\Helpers\hydrate;

class EntrepriseRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function findByUserId(int $userId): ?Entreprise
    {
        $query = $this->pdo->prepare("SELECT * FROM entreprise WHERE user_id = :user_id");
        $query->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $query->execute();

        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : hydrate(Entreprise::class, $ligne);
    }

    public function siretExiste(string $siret): bool
    {
        $query = $this->pdo->prepare("SELECT COUNT(*) FROM entreprise WHERE siret = :siret");
        $query->bindValue(':siret', $siret, PDO::PARAM_STR);
        $query->execute();

        return (int) $query->fetchColumn() > 0;
    }

    public function updateAdresse(int $id, string $adresse): void
    {
        $query = $this->pdo->prepare("UPDATE entreprise SET adresse = :adresse WHERE id = :id");
        $query->execute(['adresse' => $adresse, 'id' => $id]);
    }

    public function insert(Entreprise $entreprise): int
    {
        // `certifie` reste à 0 : c'est à l'école / un admin de certifier une entreprise
        $query = $this->pdo->prepare(
            "INSERT INTO entreprise (user_id, adresse, siret) VALUES (:user_id, :adresse, :siret)"
        );
        $query->execute([
            'user_id' => $entreprise->getUserId(),
            'adresse' => $entreprise->getAdresse(),
            'siret' => $entreprise->getSiret(),
        ]);

        $id = (int) $this->pdo->lastInsertId();
        $entreprise->setId($id);

        return $id;
    }
}
