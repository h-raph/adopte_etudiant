<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use function App\Helpers\hydrate;

class StudentRepository
{
    // Colonnes du profil + celles du compte associé
    private const SELECT = "SELECT s.*, u.nom, u.prenom, u.pseudo, u.email
                            FROM students s
                            JOIN `user` u ON u.id = s.user_id";

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** @return Student[] */
    public function findAll(): array
    {
        $query = $this->pdo->query(self::SELECT . " ORDER BY u.nom, u.prenom");

        $students = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $students[] = hydrate(Student::class, $ligne);
        }

        return $students;
    }

    public function findById(int $id): ?Student
    {
        $query = $this->pdo->prepare(self::SELECT . " WHERE s.id = :id");
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : hydrate(Student::class, $ligne);
    }

    public function findByUserId(int $userId): ?Student
    {
        $query = $this->pdo->prepare(self::SELECT . " WHERE s.user_id = :user_id");
        $query->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $query->execute();

        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : hydrate(Student::class, $ligne);
    }

    /** @return string[] les compétences (skills) de l'étudiant */
    public function findCompetences(int $studentId): array
    {
        $query = $this->pdo->prepare(
            "SELECT sk.competence
             FROM attributions_skills a
             JOIN skills sk ON sk.id = a.skill_id
             WHERE a.student_id = :student_id
             ORDER BY sk.competence"
        );
        $query->bindValue(':student_id', $studentId, PDO::PARAM_INT);
        $query->execute();

        return $query->fetchAll(PDO::FETCH_COLUMN);
    }

    public function insert(Student $student): int
    {
        $sql = "INSERT INTO students (user_id, date_naissance, ville, formation, niveau, marketing, design,
                                      developpement, recherche, description, photo, disponible)
                VALUES (:user_id, :date_naissance, :ville, :formation, :niveau, :marketing, :design,
                        :developpement, :recherche, :description, :photo, :disponible)";
        $query = $this->pdo->prepare($sql);
        $query->execute([
            'user_id' => $student->getUserId(),
            'date_naissance' => $student->getDateNaissance(),
            'ville' => $student->getVille(),
            'formation' => $student->getFormation(),
            'niveau' => $student->getNiveau(),
            'marketing' => $student->getMarketing(),
            'design' => $student->getDesign(),
            'developpement' => $student->getDeveloppement(),
            'recherche' => $student->getRecherche(),
            'description' => $student->getDescription(),
            'photo' => $student->getPhoto(),
            'disponible' => $student->isDisponible() ? 1 : 0,
        ]);

        $id = (int) $this->pdo->lastInsertId();
        $student->setId($id);

        return $id;
    }
}
