DROP DATABASE IF EXISTS adopte_un_etudiant;
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS adopte_un_etudiant;
USE adopte_un_etudiant;

DROP TABLE IF EXISTS projets;
DROP TABLE IF EXISTS experiences;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS dislike;
DROP TABLE IF EXISTS attributions_skills;
DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS favorite;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS entreprise;
DROP TABLE IF EXISTS user;

CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    pseudo VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    /* type de compte : un étudiant a une ligne dans `students`, une entreprise dans `entreprise` */
    role ENUM('etudiant', 'entreprise') NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    date_naissance DATE NOT NULL,
    ville VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) DEFAULT NULL,
    formation VARCHAR(100) NOT NULL,
    /* niveau = année de l'étudiant : 1 = B1, 2 = B2, 3 = B3, 4 = M1, 5 = M2 */
    niveau INT NOT NULL,
    /* marketing, design, developpement : capacité par rapport à son niveau
       0 = pas du tout au niveau
       1 = pas suffisamment au niveau
       2 = au niveau attendu
       3 = au-dessus du niveau */
    marketing INT NOT NULL CHECK (marketing BETWEEN 0 AND 3),
    design INT NOT NULL CHECK (design BETWEEN 0 AND 3),
    developpement INT NOT NULL CHECK (developpement BETWEEN 0 AND 3),
    recherche VARCHAR(20) NOT NULL,
    description TEXT NOT NULL,
    /* nom du fichier dans public/assets/uploads/photos/ */
    photo VARCHAR(255) DEFAULT NULL,
    /* nom du fichier dans public/assets/uploads/bannieres/ */
    banniere VARCHAR(255) DEFAULT NULL,
    disponible TINYINT(1) NOT NULL DEFAULT 1,
    portfolio VARCHAR(255) DEFAULT NULL,
    /* nom du fichier dans public/assets/uploads/cv/ */
    cv VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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


CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    competence VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE attributions_skills (
    student_id INT NOT NULL,
    skill_id INT NOT NULL,
    PRIMARY KEY (student_id, skill_id),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE entreprise (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    adresse VARCHAR(255) NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    siret VARCHAR(14) NOT NULL UNIQUE,
    /* 1 = entreprise vérifiée par l'école : affiche le badge sur sa page et dans les messages */
    certifie TINYINT(1) NOT NULL DEFAULT 0,
    siteinternet VARCHAR(255) DEFAULT NULL,
    linkedin VARCHAR(255) DEFAULT NULL,
    /* image du site de l'entreprise : nom du fichier dans public/assets/img/entreprises/ */
    banniere VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE favorite (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    entreprise_id INT NOT NULL,
    sens TINYINT(1) NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (entreprise_id) REFERENCES entreprise(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE dislike (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    student_id INT NOT NULL,
    UNIQUE (user_id, student_id),
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entreprise_id INT NOT NULL,
    student_id INT NOT NULL,
    expediteur ENUM('entreprise', 'etudiant') NOT NULL,
    type ENUM('texte', 'coordonnees') NOT NULL DEFAULT 'texte',
    contenu TEXT NOT NULL,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entreprise_id) REFERENCES entreprise(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


/* Mot de passe de tous les comptes de test : coucou */
INSERT INTO user (nom, prenom, pseudo, email, mot_de_passe, role) VALUES
('smith', 'john', 'MR.Goofy', 'johnsmith12@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('pignon', 'fabrice', 'Nova Agence', 'contact@nova-agence.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
('bernard', 'emma', 'EmmaDraw', 'emma.bernard@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('petit', 'nathan', 'DataNat', 'nathan.petit@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('robert', 'chloe', 'ChloeSocial', 'chloe.robert@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('richard', 'hugo', 'HugoCSS', 'hugo.richard@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('durand', 'lea', 'LeaDA', 'lea.durand@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('dubois', 'tom', 'TomMotion', 'tom.dubois@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('moreau', 'ines', 'InesSecu', 'ines.moreau@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('laurent', 'louis', 'Louis3D', 'louis.laurent@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('simon', 'jade', 'JadeCM', 'jade.simon@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('lefebvre', 'yanis', 'YanisDev', 'yanis.lefebvre@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('garnier', 'claire', 'Pixel Forge', 'contact@pixelforge.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
('roux', 'mehdi', 'Bleu Citron', 'rh@bleucitron.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
('faure', 'sophie', 'Atelier Brume', 'contact@atelierbrume.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
/* Vraie entreprise, infos publiques ; le contact et l'email sont fictifs */
('exemple', 'contact', 'Alsacréations', 'alsacreations@example.com', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise');

INSERT INTO students (user_id, date_naissance, ville, formation, niveau, marketing, design, developpement, recherche, description, photo, disponible, portfolio) VALUES
(1, '2006-03-14', 'Lyon', 'Bachelor Développement Web', 2, 0, 1, 2, 'Alternance', 'Passionné de back-end, j''aime les projets PHP bien structurés.', 'john.jpg', 1, 'https://johnportfolio.fr'),
(3, '2007-06-02', 'Paris', 'Bachelor Design Graphique', 1, 1, 2, 0, 'Stage', 'Je crée des identités visuelles et des maquettes Figma soignées.', 'emma.jpg', 1, 'https://emmaportfolio.fr'),
(4, '2004-09-21', 'Bordeaux', 'Mastère Data', 4, 1, 0, 2, 'Alternance', 'Je transforme les données en tableaux de bord utiles.', 'nathan.jpg', 1, 'https://nathanportfolio.fr'),
(5, '2005-01-30', 'Lille', 'Bachelor Marketing Digital', 3, 3, 1, 0, 'Stage', 'Réseaux sociaux, SEO et création de contenu sont mon terrain de jeu.', 'chloe.jpg', 1, 'https://chloeportfolio.fr'),
(6, '2006-07-11', 'Nantes', 'Bachelor Développement Web', 2, 0, 2, 2, 'Stage', 'Front-end et animations CSS, je soigne chaque pixel.', 'hugo.jpg', 1, 'https://hugportfolio.fr'),
(7, '2003-11-05', 'Marseille', 'Mastère Direction Artistique', 5, 2, 3, 0, 'CDI', 'Directrice artistique en devenir, je pilote des projets de A à Z.', 'lea.jpg', 0, 'https://leaportfolio.fr'),
(8, '2007-04-18', 'Toulouse', 'Bachelor Audiovisuel', 1, 1, 2, 0, 'Stage', 'Montage, motion design et un peu de 3D sous Blender.', 'tom.jpg', 1, 'https://tomportfolio.fr'),
(9, '2004-02-27', 'Lyon', 'Mastère Cybersécurité', 4, 0, 0, 3, 'Alternance', 'Je sécurise les applis web et j''adore les CTF.', 'ines.jpg', 1, 'https://inesportfolio.fr'),
(10, '2005-08-09', 'Rennes', 'Bachelor Jeu Vidéo', 3, 0, 2, 2, 'Alternance', 'Game designer et modélisateur 3D, fan de jeux indés.', 'louis.jpg', 1, 'https://louisportfolio.fr'),
(11, '2006-10-23', 'Paris', 'Bachelor Marketing Digital', 2, 2, 1, 0, 'Alternance', 'Community manager créative, toujours à l''affût des tendances.', 'jade.jpg', 1, 'https://jadeportfolio.fr'),
(12, '2005-12-01', 'Montpellier', 'Bachelor Développement Web', 3, 2, 1, 3, 'Alternance', 'Développeur full-stack qui aime aussi le growth hacking.', 'yanis.jpg', 1, 'https://yanisportfolio.fr');

INSERT INTO entreprise (user_id, adresse, siret, certifie, siteinternet, linkedin, banniere) VALUES
(2, '27 rue Oberkampf, 75011 Paris', '88123456700018', 0, 'https://pixelforge.fr', NULL, NULL),
(13, '12 rue de la République, 69002 Lyon', '81234567800012', 1, 'https://lemanu-student.fr', 'https://www.linkedin.com/company/pixel-forge-exemple', NULL),
(14, '45 avenue Jean Jaurès, 75019 Paris', '79876543200034', 0, 'https://bleucitron.fr', NULL, NULL),
(15, '8 quai des Chartrons, 33000 Bordeaux', '84512378900056', 1, 'https://atelierbrume.fr', 'https://www.linkedin.com/company/atelier-brume-exemple', NULL),
(16, '10 place du Temple Neuf, 67000 Strasbourg', '48794250000033', 1, 'https://www.alsacreations.fr', 'https://www.linkedin.com/company/alsacreations/', 'alsacreations.jpg');

INSERT INTO skills (competence) VALUES
('PHP'), ('SQL'), ('HTML / CSS'), ('Figma'), ('Photoshop'), ('Illustrator'),
('Python'), ('SEO'), ('Réseaux sociaux'), ('JavaScript'), ('Premiere Pro'), ('Blender'),
('API REST'), ('Docker'), ('Express.js'), ('Flutter'), ('Git'), ('MySQL'), ('Next.js'), ('Node.js');

INSERT INTO attributions_skills (student_id, skill_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5), (1, 6),
(2, 4), (2, 5), (2, 6),
(3, 7), (3, 2),
(4, 8), (4, 9),
(5, 10), (5, 3), (5, 4),
(6, 4), (6, 6), (6, 5),
(7, 11), (7, 12),
(8, 7), (8, 1), (8, 2),
(9, 12), (9, 10),
(10, 9), (10, 5),
(11, 1), (11, 10), (11, 8);

INSERT INTO experiences (student_id, poste, entreprise, date_debut, date_fin) VALUES
(1, 'Caissier (CDI étudiant)', 'Carrefour', '2026-09-01', NULL),
(1, 'Stage développeur PHP', 'Nova Agence', '2026-04-01', '2026-06-01'),
(2, 'Stage graphiste', 'Pixel Forge', '2026-05-01', '2026-07-01');

/* sens 0 = l'entreprise a l'étudiant en favori, sens 1 = l'étudiant a l'entreprise en favori */
INSERT INTO favorite (student_id, entreprise_id, sens) VALUES
/* Entreprises -> étudiants (2 à 4 chacune) */
(1, 1, 0), (5, 1, 0), (11, 1, 0),
(2, 2, 0), (6, 2, 0), (7, 2, 0), (9, 2, 0),
(4, 3, 0), (10, 3, 0),
(3, 4, 0), (8, 4, 0),
/* Étudiants -> entreprises (0 à 2 chacun) */
(1, 1, 1), (1, 2, 1),
(2, 2, 1),
(3, 4, 1),
(4, 3, 1),
(5, 1, 1),
(7, 2, 1), (7, 4, 1),
(8, 4, 1),
(9, 2, 1),
(10, 3, 1), (10, 1, 1),
(11, 1, 1);

INSERT INTO messages (entreprise_id, student_id, expediteur, contenu, date_envoi) VALUES
(1, 1, 'entreprise', 'Bonjour John, votre profil nous intéresse pour une alternance en développement PHP.', '2026-12-10 09:15:00'),
(1, 1, 'etudiant', 'Bonjour, merci pour votre message ! Je suis disponible pour en discuter.', '2026-12-10 10:02:00'),
(1, 1, 'entreprise', 'Parfait, seriez-vous libre jeudi pour un appel ?', '2026-12-10 10:30:00'),
(1, 3, 'entreprise', 'Bonjour Emma, nous cherchons une stagiaire en design graphique.', '2026-12-12 14:00:00'),
(2, 1, 'entreprise', 'Bonjour, Pixel Forge aimerait échanger avec vous.', '2026-12-11 16:45:00');
