<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use function App\Helpers\hydrate;

class StudentRepository
{
    // Colonnes du profil + celles du compte associé
    private const SELECT = "SELECT s.*, u.nom, u.prenom, u.pseudo, u.email, u.masque, u.role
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
        $query = $this->pdo->query(self::SELECT . " WHERE u.role <> 'admin' ORDER BY u.nom, u.prenom");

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

    /**
     * Quelques étudiants disponibles tirés au hasard (page d'accueil).
     * @param int $saufUserId compte à ignorer (le sien, quand un étudiant est connecté)
     * @return Student[]
     */
    public function findAuHasard(int $nombre, int $saufUserId = 0): array
    {
        $query = $this->pdo->prepare(
            self::SELECT . " WHERE s.disponible = 1 AND u.role <> 'admin' AND s.user_id <> :sauf_user_id ORDER BY RAND() LIMIT :nombre"
        );
        $query->bindValue(':sauf_user_id', $saufUserId, PDO::PARAM_INT);
        $query->bindValue(':nombre', $nombre, PDO::PARAM_INT);
        $query->execute();

        return array_map(
            fn (array $ligne): Student => hydrate(Student::class, $ligne),
            $query->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    public function findRecommandables(int $saufId, int $saufUserId): array
    {
        $query = $this->pdo->prepare(
            self::SELECT . " WHERE s.disponible = 1 AND u.masque = 0 AND u.role <> 'admin' AND s.id <> :sauf_id AND s.user_id <> :sauf_user_id"
        );
        $query->bindValue(':sauf_id', $saufId, PDO::PARAM_INT);
        $query->bindValue(':sauf_user_id', $saufUserId, PDO::PARAM_INT);
        $query->execute();

        $students = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $students[] = hydrate(Student::class, $ligne);
        }

        return $students;
    }

    public function findAProposer(int $entrepriseId, array $niveaux, array $formations, array $recherches, array $exclus, bool $avecMasques = false): array
    {
        $sql = self::SELECT . " WHERE s.disponible = 1 AND u.role <> 'admin'" . ($avecMasques ? '' : ' AND u.masque = 0') . "
                AND s.id NOT IN (SELECT f.student_id FROM favorite f WHERE f.entreprise_id = :entreprise_id AND f.sens = 0)";
        $parametres = ['entreprise_id' => $entrepriseId];

        foreach (array_values($exclus) as $i => $id) {
            $sql .= " AND s.id <> :exclu$i";
            $parametres['exclu' . $i] = $id;
        }

        if (array_intersect(['Stage', 'Alternance'], $recherches) !== []) {
            $recherches[] = 'Stage ou alternance';
        }

        $filtres = ['niveau' => $niveaux, 'formation' => $formations, 'recherche' => array_unique($recherches)];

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

    public function updateDisponible(int $id, bool $disponible): void
    {
        $query = $this->pdo->prepare('UPDATE students SET disponible = :disponible WHERE id = :id');
        $query->execute(['disponible' => $disponible ? 1 : 0, 'id' => $id]);
    }

    public function updateRecherche(int $id, string $recherche): void
    {
        $query = $this->pdo->prepare("UPDATE students SET recherche = :recherche WHERE id = :id");
        $query->execute(['recherche' => $recherche, 'id' => $id]);
    }

    public function findVilles(): array
    {
        $query = $this->pdo->prepare("SELECT DISTINCT s.ville FROM students s JOIN `user` u ON u.id = s.user_id WHERE s.disponible = 1 AND u.masque = 0 AND u.role <> 'admin' ORDER BY s.ville");
        $query->execute();

        return $query->fetchAll(PDO::FETCH_COLUMN);
    }

    public function updateProjet(int $id, ?string $projet): void
    {
        $query = $this->pdo->prepare("UPDATE students SET projet = :projet WHERE id = :id");
        $query->execute(['projet' => $projet, 'id' => $id]);
    }

    public function updateTelephone(int $id, ?string $telephone): void
    {
        $query = $this->pdo->prepare("UPDATE students SET telephone = :telephone WHERE id = :id");
        $query->execute(['telephone' => $telephone, 'id' => $id]);
    }

    public function findFormations(): array
    {
        $query = $this->pdo->prepare("SELECT DISTINCT s.formation FROM students s JOIN `user` u ON u.id = s.user_id WHERE u.role <> 'admin' ORDER BY s.formation");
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

    public function findCompetencesParEtudiant(): array
    {
        $query = $this->pdo->prepare(
            "SELECT a.student_id, sk.competence
             FROM attributions_skills a
             JOIN skills sk ON sk.id = a.skill_id"
        );
        $query->execute();

        $competences = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $competences[(int) $ligne['student_id']][] = $ligne['competence'];
        }

        return $competences;
    }

    /** @return array<int, string> toutes les compétences proposées : id => libellé */
    public function findSkills(): array
    {
        $query = $this->pdo->query("SELECT id, competence FROM skills ORDER BY competence");

        return $query->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /** Remplace les compétences de l'étudiant. @param int[] $skillIds */
    public function updateCompetences(int $studentId, array $skillIds): void
    {
        $query = $this->pdo->prepare("DELETE FROM attributions_skills WHERE student_id = :student_id");
        $query->execute(['student_id' => $studentId]);

        $query = $this->pdo->prepare(
            "INSERT INTO attributions_skills (student_id, skill_id) VALUES (:student_id, :skill_id)"
        );
        foreach ($skillIds as $skillId) {
            $query->execute(['student_id' => $studentId, 'skill_id' => $skillId]);
        }
    }

    public function update(Student $student): void
    {
        $query = $this->pdo->prepare(
            "UPDATE students
             SET date_naissance = :date_naissance, ville = :ville, formation = :formation, niveau = :niveau,
                 marketing = :marketing, design = :design, developpement = :developpement,
                 recherche = :recherche, description = :description, disponible = :disponible,
                 portfolio = :portfolio, photo = :photo, banniere = :banniere
             WHERE id = :id"
        );
        $query->execute([
            'date_naissance' => $student->getDateNaissance(),
            'ville' => $student->getVille(),
            'formation' => $student->getFormation(),
            'niveau' => $student->getNiveau(),
            'marketing' => $student->getMarketing(),
            'design' => $student->getDesign(),
            'developpement' => $student->getDeveloppement(),
            'recherche' => $student->getRecherche(),
            'description' => $student->getDescription(),
            'disponible' => $student->isDisponible() ? 1 : 0,
            'portfolio' => $student->getPortfolio(),
            'id' => $student->getId(),
            'photo' => $student->getPhoto(),
            'banniere' => $student->getBanniere(),
        ]);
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
