<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use function App\Helpers\hydrate;

class ExperienceRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** @return Experience[] les postes en cours d'abord, puis du plus récent au plus ancien */
    public function findByStudentId(int $studentId): array
    {
        $query = $this->pdo->prepare(
            "SELECT * FROM experiences WHERE student_id = :student_id
             ORDER BY date_fin IS NULL DESC, date_fin DESC, date_debut DESC, id DESC"
        );
        $query->execute(['student_id' => $studentId]);

        return array_map(fn (array $ligne) => hydrate(Experience::class, $ligne), $query->fetchAll(PDO::FETCH_ASSOC));
    }

    public function countParEtudiant(): array
    {
        $query = $this->pdo->prepare("SELECT student_id, COUNT(*) FROM experiences GROUP BY student_id");
        $query->execute();

        return $query->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function insert(Experience $experience): void
    {
        $query = $this->pdo->prepare(
            "INSERT INTO experiences (student_id, poste, entreprise, date_debut, date_fin)
             VALUES (:student_id, :poste, :entreprise, :date_debut, :date_fin)"
        );
        $query->execute([
            'student_id' => $experience->getStudentId(),
            'poste' => $experience->getPoste(),
            'entreprise' => $experience->getEntreprise(),
            'date_debut' => $experience->getDateDebut(),
            'date_fin' => $experience->getDateFin(),
        ]);
    }

    /** Le student_id dans le WHERE empêche de modifier l'expérience de quelqu'un d'autre. */
    public function update(Experience $experience): void
    {
        $query = $this->pdo->prepare(
            "UPDATE experiences
             SET poste = :poste, entreprise = :entreprise, date_debut = :date_debut, date_fin = :date_fin
             WHERE id = :id AND student_id = :student_id"
        );
        $query->execute([
            'poste' => $experience->getPoste(),
            'entreprise' => $experience->getEntreprise(),
            'date_debut' => $experience->getDateDebut(),
            'date_fin' => $experience->getDateFin(),
            'id' => $experience->getId(),
            'student_id' => $experience->getStudentId(),
        ]);
    }

    public function delete(int $id, int $studentId): void
    {
        $query = $this->pdo->prepare("DELETE FROM experiences WHERE id = :id AND student_id = :student_id");
        $query->execute(['id' => $id, 'student_id' => $studentId]);
    }
}
