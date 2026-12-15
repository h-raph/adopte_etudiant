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

    public function findAProposer(int $entrepriseId, array $niveaux, array $formations, array $recherches, array $exclus): array
    {
        $sql = self::SELECT . " WHERE s.disponible = 1
                AND s.id NOT IN (SELECT f.student_id FROM favorite f WHERE f.entreprise_id = :entreprise_id AND f.sens = 0)";
        $parametres = ['entreprise_id' => $entrepriseId];

        foreach (array_values($exclus) as $i => $id) {
            $sql .= " AND s.id <> :exclu$i";
            $parametres['exclu' . $i] = $id;
        }

        $filtres = ['niveau' => $niveaux, 'formation' => $formations, 'recherche' => $recherches];

        foreach ($filtres as $colonne => $valeurs) {
            if ($valeurs === []) {
                continue;
            }

            $noms = [];
            foreach (array_values($valeurs) as $i => $valeur) {
                $noms[] = ':' . $colonne . $i;
                $parametres[$colonne . $i] = $valeur;
            }

            $sql .= " AND s.$colonne IN (" . implode(', ', $noms) . ")";
        }

        $query = $this->pdo->prepare($sql . " ORDER BY s.id");
        $query->execute($parametres);

        $students = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $students[] = hydrate(Student::class, $ligne);
        }

        return $students;
    }

    public function updateTelephone(int $id, ?string $telephone): void
    {
        $query = $this->pdo->prepare("UPDATE students SET telephone = :telephone WHERE id = :id");
        $query->execute(['telephone' => $telephone, 'id' => $id]);
    }

    public function findFormations(): array
    {
        $query = $this->pdo->prepare("SELECT DISTINCT formation FROM students ORDER BY formation");
        $query->execute();

        return $query->fetchAll(PDO::FETCH_COLUMN);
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
