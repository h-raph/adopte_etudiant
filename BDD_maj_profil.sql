/* Mise à jour d'une base existante pour la page profil : AUCUNE donnée n'est effacée.
   À importer une seule fois (inutile si vous réimportez BDD.sql en entier). */
SET NAMES utf8mb4;
USE adopte_un_etudiant;

ALTER TABLE students
    ADD COLUMN portfolio VARCHAR(255) DEFAULT NULL,
    ADD COLUMN cv VARCHAR(255) DEFAULT NULL;

CREATE TABLE experiences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    poste VARCHAR(150) NOT NULL,
    entreprise VARCHAR(150) NOT NULL,
    /* seuls le mois et l'année comptent : le jour vaut toujours 1 */
    date_debut DATE NOT NULL,
    /* NULL = toujours en poste */
    date_fin DATE DEFAULT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE projets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    titre VARCHAR(150) NOT NULL,
    /* nom du fichier dans public/assets/uploads/projets/ */
    image VARCHAR(255) NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO skills (competence) VALUES
('API REST'), ('Docker'), ('Express.js'), ('Flutter'), ('Git'), ('MySQL'), ('Next.js'), ('Node.js');
