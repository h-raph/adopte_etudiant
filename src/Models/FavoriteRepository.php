<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class FavoriteRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function insertEntreprise(int $studentId, int $entrepriseId): int
    {
        $query = $this->pdo->prepare(
            "INSERT INTO favorite (student_id, entreprise_id, sens) VALUES (:student_id, :entreprise_id, 0)"
        );
        $query->execute([
            'student_id' => $studentId,
            'entreprise_id' => $entrepriseId,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function deleteEntreprise(int $entrepriseId): void
    {
        $query = $this->pdo->prepare("DELETE FROM favorite WHERE entreprise_id = :entreprise_id AND sens = 0");
        $query->execute(['entreprise_id' => $entrepriseId]);
    }
}
