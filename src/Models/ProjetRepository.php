<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/** Projets phares d'un étudiant (table `projets`) : un titre et une image. */
class ProjetRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** @return array<array{id: int, student_id: int, titre: string, image: string}> */
    public function findByStudentId(int $studentId): array
    {
        $query = $this->pdo->prepare("SELECT * FROM projets WHERE student_id = :student_id ORDER BY id DESC");
        $query->execute(['student_id' => $studentId]);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<int, string> id de l'étudiant => image de son projet phare (le plus récent) */
    public function findImagesPhares(): array
    {
        $query = $this->pdo->query(
            "SELECT student_id, image FROM projets WHERE id IN (SELECT MAX(id) FROM projets GROUP BY student_id)"
        );

        return $query->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function insert(int $studentId, string $titre, string $image): void
    {
        $query = $this->pdo->prepare(
            "INSERT INTO projets (student_id, titre, image) VALUES (:student_id, :titre, :image)"
        );
        $query->execute(['student_id' => $studentId, 'titre' => $titre, 'image' => $image]);
    }

    public function delete(int $id, int $studentId): void
    {
        $query = $this->pdo->prepare("DELETE FROM projets WHERE id = :id AND student_id = :student_id");
        $query->execute(['id' => $id, 'student_id' => $studentId]);
    }
}
