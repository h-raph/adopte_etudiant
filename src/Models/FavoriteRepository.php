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

    public function findStudentIdsEntreprise(int $entrepriseId): array
    {
        $query = $this->pdo->prepare("SELECT student_id FROM favorite WHERE entreprise_id = :entreprise_id AND sens = 0");
        $query->execute(['entreprise_id' => $entrepriseId]);

        return array_map('intval', $query->fetchAll(PDO::FETCH_COLUMN));
    }

    public function estFavoriEtudiant(int $studentId, int $entrepriseId): bool
    {
        $query = $this->pdo->prepare(
            "SELECT COUNT(*) FROM favorite WHERE student_id = :student_id AND entreprise_id = :entreprise_id AND sens = 1"
        );
        $query->execute(['student_id' => $studentId, 'entreprise_id' => $entrepriseId]);

        return (int) $query->fetchColumn() > 0;
    }

    public function basculerEtudiant(int $studentId, int $entrepriseId): void
    {
        $parametres = ['student_id' => $studentId, 'entreprise_id' => $entrepriseId];

        if ($this->estFavoriEtudiant($studentId, $entrepriseId)) {
            $query = $this->pdo->prepare(
                "DELETE FROM favorite WHERE student_id = :student_id AND entreprise_id = :entreprise_id AND sens = 1"
            );
        } else {
            $query = $this->pdo->prepare(
                "INSERT INTO favorite (student_id, entreprise_id, sens) VALUES (:student_id, :entreprise_id, 1)"
            );
        }

        $query->execute($parametres);
    }

    public function deleteEntreprise(int $entrepriseId): void
    {
        $query = $this->pdo->prepare("DELETE FROM favorite WHERE entreprise_id = :entreprise_id AND sens = 0");
        $query->execute(['entreprise_id' => $entrepriseId]);
    }
}
