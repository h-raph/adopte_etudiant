SET NAMES utf8mb4;
DROP DATABASE IF EXISTS adopte_un_etudiant;
CREATE DATABASE IF NOT EXISTS adopte_un_etudiant;
USE adopte_un_etudiant;


CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    pseudo VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    /* type de compte : un étudiant a une ligne dans `students`, une entreprise dans `entreprise` */
    role ENUM('etudiant', 'entreprise', 'admin') NOT NULL,
    masque TINYINT(1) NOT NULL DEFAULT 0,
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
    banniere VARCHAR(255) DEFAULT NULL,
    projet VARCHAR(255) DEFAULT NULL,
    disponible TINYINT(1) NOT NULL DEFAULT 1,
    portfolio VARCHAR(255) DEFAULT NULL,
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
    photo VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE demandes_verification (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entreprise_id INT NOT NULL,
    message VARCHAR(254) NOT NULL,
    piece VARCHAR(255) NOT NULL,
    statut ENUM('en_attente', 'acceptee', 'refusee') NOT NULL DEFAULT 'en_attente',
    motif_refus VARCHAR(254) DEFAULT NULL,
    bloque_jusqu_au DATETIME DEFAULT NULL,
    date_demande DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_traitement DATETIME DEFAULT NULL,
    FOREIGN KEY (entreprise_id) REFERENCES entreprise(id) ON DELETE CASCADE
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
('SMITH', 'John', 'MR.Goofy', 'goofy@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('PIGNON', 'Fabrice', 'Nova Agence', 'contact@nova-agence.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
('BERNARD', 'Emma', 'EmmaDraw', 'emma.bernard@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('PETIT', 'Nathan', 'DataNat', 'nathan.petit@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('ROBERT', 'Chloe', 'ChloeSocial', 'chloe.robert@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('RICHARD', 'Hugo', 'HugoCSS', 'hugo.richard@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('DURAND', 'Lea', 'LeaDA', 'lea.durand@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('DUBOIS', 'Tom', 'TomMotion', 'tom.dubois@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('MOREAU', 'Ines', 'InesSecu', 'ines.moreau@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('LAURENT', 'Louis', 'Louis3D', 'louis.laurent@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('SIMON', 'Jade', 'JadeCM', 'jade.simon@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('LEFEBVRE', 'Yanis', 'YanisDev', 'yanis.lefebvre@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('GARNIER', 'Claire', 'Pixel Forge', 'contact@pixelforge.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
('ROUX', 'Mehdi', 'Bleu Citron', 'rh@bleucitron.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
('FAURE', 'Sophie', 'Atelier Brume', 'contact@atelierbrume.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
('PETIT', 'Camille', 'CamDesign', 'camillepetit@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('MOREAU', 'Lucas', 'LucasBack', 'lucasmoreau@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('LAMBERT', 'Sarah', 'SarahGrowth', 'sarahlambert@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('GIRARD', 'Mathis', 'MathisJS', 'mathisgirard@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('FONTAINE', 'Lena', 'LenaUX', 'lenafontaine@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('CHEVALIER', 'Noah', 'NoahNode', 'noahchevalier@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('ROUSSEL', 'Manon', 'ManonVideo', 'manonroussel@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('BENALI', 'Adam', 'AdamData', 'adambenali@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('MARCHAND', 'Zoe', 'ZoeCM', 'zoemarchand@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('LEFEVRE', 'Enzo', 'EnzoFlutter', 'enzolefevre@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('DUMONT', 'Clara', 'ClaraBrand', 'claradumont@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('MERCIER', 'Theo', 'TheoGame', 'theomercier@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('ROCHE', 'Alice', 'AliceIllu', 'alice.roche@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('BLANC', 'Julien', 'JulienPhoto', 'julien.blanc@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('HENRY', 'Lou', 'LouPlume', 'lou.henry@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('GAUTHIER', 'Maxime', 'MaxProjet', 'maxime.gauthier@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('PERRIN', 'Yasmine', 'YasCloud', 'yasmine.perrin@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('MOREL', 'Victor', 'VictorIA', 'victor.morel@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('FOURNIER', 'Nina', 'NinaSon', 'nina.fournier@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('ANDRE', 'Karim', 'KarimShop', 'karim.andre@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('LEGRAND', 'Oceane', 'OceaneObjet', 'oceane.legrand@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('GUERIN', 'Paul', 'PaulWeb', 'paul.guerin@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('DUPUIS', 'Ambre', 'AmbreEvent', 'ambre.dupuis@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('CARON', 'Hugo', 'HugoTest', 'hugo.caron@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('ROBIN', 'Lina', 'LinaInterieur', 'lina.robin@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('COLIN', 'Samuel', 'SamDataviz', 'samuel.colin@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('BARBIER', 'Eva', 'EvaAnim', 'eva.barbier@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('RENAUD', 'Arthur', 'ArthurPHP', 'arthur.renaud@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('FAURE', 'Ines', 'InesCM', 'ines.faure@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('LUCAS', 'Marie', 'MarieFigma', 'marie.lucas@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('NOEL', 'Bastien', 'BastienData', 'bastien.noel@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('LEMOINE', 'Hugo', 'Studio Nébuleuse', 'hello@studionebuleuse.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
('BERNARD', 'Ines', 'DataPulse', 'jobs@datapulse.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
('VIDAL', 'Marc', 'Agence Kraft', 'contact@agencekraft.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
('EXEMPLE', 'Contact', 'Alsacréations', 'alsacreations@example.com', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'entreprise'),
('BANQUETTI', 'Raphaël', 'Rafiie', 'raphael.banquetti@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('BEQUET', 'Ange', 'AngeBequet', 'ange.bequet@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'etudiant'),
('ADMIN', 'Admin', 'admin', 'admin@lamanu-student.fr', '$2y$10$NkrFWn8Zl8KbYk6xmhnFXel76YayIzW1yhAtuUvTOTlQRh94UD3W2', 'admin');

INSERT INTO students (user_id, date_naissance, ville, formation, niveau, marketing, design, developpement, recherche, description, photo, banniere, projet, disponible, portfolio) VALUES
(1, '2006-03-14', 'Chartres', 'Développement IA et Data', 2, 0, 1, 2, 'Alternance', 'Passionné de back-end, j''aime les projets PHP bien structurés.', NULL, NULL, NULL, 1, NULL),
(3, '2007-06-02', 'Paris', 'Design Création Numérique', 1, 1, 2, 0, 'Stage', 'Je crée des identités visuelles et des maquettes Figma soignées.', 'emmadraw-pp.webp', 'emmadraw-banniere.webp', 'emmadraw-projet.webp', 1, NULL),
(4, '2004-09-21', 'Paris', 'Développement IA et Data', 4, 1, 0, 2, 'Alternance', 'Je transforme les données en tableaux de bord utiles.', NULL, NULL, NULL, 1, NULL),
(5, '2005-01-30', 'Dreux', 'Marketing Digital', 3, 3, 1, 0, 'Stage', 'Réseaux sociaux, SEO et création de contenu sont mon terrain de jeu.', 'chloesocial-pp.webp', 'chloesocial-banniere.webp', 'chloesocial-projet.webp', 1, NULL),
(6, '2006-07-11', 'Dreux', 'Développement IA et Data', 2, 0, 2, 2, 'Stage', 'Front-end et animations CSS, je soigne chaque pixel.', 'hugocss-pp.webp', 'hugocss-banniere.webp', 'hugocss-projet.webp', 1, NULL),
(7, '2003-11-05', 'Chartres', 'Design Création Numérique', 5, 2, 3, 0, 'Alternance', 'Directrice artistique en devenir, je pilote des projets de A à Z.', NULL, NULL, NULL, 0, NULL),
(8, '2007-04-18', 'Dreux', 'Design Création Numérique', 1, 1, 2, 0, 'Stage', 'Montage, motion design et un peu de 3D sous Blender.', 'tommotion-pp.webp', 'tommotion-banniere.webp', 'tommotion-projet.webp', 1, NULL),
(9, '2004-02-27', 'Senonches', 'Développement IA et Data', 4, 0, 0, 3, 'Alternance', 'Je sécurise les applis web et j''adore les CTF.', 'inessecu-pp.webp', 'inessecu-banniere.webp', 'inessecu-projet.webp', 1, NULL),
(10, '2005-08-09', 'Chartres', 'Design Création Numérique', 3, 0, 2, 2, 'Alternance', 'Game designer et modélisateur 3D, fan de jeux indés.', 'louis3d-pp.webp', 'louis3d-banniere.webp', 'louis3d-projet.webp', 1, NULL),
(11, '2006-10-23', 'Dreux', 'Marketing Digital', 2, 2, 1, 0, 'Alternance', 'Community manager créative, toujours à l''affût des tendances.', NULL, NULL, NULL, 1, NULL),
(12, '2005-12-01', 'Chartres', 'Développement IA et Data', 3, 2, 1, 3, 'Alternance', 'Développeur full-stack qui aime aussi le growth hacking.', NULL, NULL, NULL, 1, NULL),
(16, '2005-04-09', 'Chartres', 'Design Création Numérique', 2, 1, 3, 0, 'Stage ou alternance', 'Illustratrice et graphiste, je travaille surtout à distance.', NULL, NULL, NULL, 1, NULL),
(17, '2004-07-22', 'Chartres', 'Développement IA et Data', 3, 0, 0, 3, 'Alternance', 'Back-end avant tout : API, bases de données et Docker.', NULL, NULL, NULL, 1, NULL),
(18, '2005-10-03', 'Paris', 'Marketing Digital', 2, 3, 1, 0, 'Stage', 'Growth et SEO, j''aime les chiffres qui montent.', NULL, NULL, NULL, 1, NULL),
(19, '2007-01-17', 'Chartres', 'Développement IA et Data', 1, 0, 1, 2, 'Stage', 'Je découvre le front-end et JavaScript avec passion.', NULL, NULL, NULL, 1, NULL),
(20, '2003-05-28', 'Chartres', 'Design Création Numérique', 4, 1, 3, 1, 'Alternance', 'UX/UI designer, je conçois des interfaces claires.', NULL, NULL, NULL, 1, NULL),
(21, '2003-09-12', 'Chartres', 'Développement IA et Data', 4, 0, 0, 3, 'Stage ou alternance', 'Développeur JavaScript full-stack, Node et Next.js.', NULL, NULL, NULL, 1, NULL),
(22, '2005-02-14', 'Chartres', 'Design Création Numérique', 2, 1, 2, 0, 'Stage', 'Montage vidéo et motion design pour les réseaux.', 'manonvideo-pp.webp', 'manonvideo-banniere.webp', 'manonvideo-projet.webp', 1, NULL),
(23, '2002-11-30', 'Chartres', 'Développement IA et Data', 5, 1, 0, 3, 'Alternance', 'Data analyst, Python et SQL au quotidien.', NULL, NULL, NULL, 1, NULL),
(24, '2007-08-05', 'Chartres', 'Marketing Digital', 1, 2, 1, 0, 'Alternance', 'Je crée du contenu pour Instagram et TikTok.', NULL, NULL, NULL, 1, NULL),
(25, '2004-03-21', 'Dreux', 'Développement IA et Data', 3, 0, 1, 2, 'Alternance', 'Applications mobiles avec Flutter, du design au code.', 'enzoflutter-pp.webp', 'enzoflutter-banniere.webp', 'enzoflutter-projet.webp', 1, NULL),
(26, '2004-06-08', 'Chartres', 'Design Création Numérique', 3, 2, 2, 0, 'Stage', 'Identité de marque et contenus pour le web.', 'clarabrand-pp.webp', 'clarabrand-banniere.webp', 'clarabrand-projet.webp', 1, NULL),
(27, '2006-12-19', 'Chartres', 'Design Création Numérique', 2, 0, 2, 2, 'Stage ou alternance', 'Je crée des petits jeux en 3D sur mon temps libre.', 'theogame-pp.webp', 'theogame-banniere.webp', 'theogame-projet.webp', 1, NULL),
(28, '2005-03-11', 'Paris', 'Design Création Numérique', 2, 1, 3, 0, 'Stage', 'Illustratrice 2D, je dessine des univers pour l''édition et le web.', 'aliceillu-pp.webp', 'aliceillu-banniere.webp', 'aliceillu-projet.webp', 1, NULL),
(29, '2004-09-02', 'Chartres', 'Design Création Numérique', 3, 1, 2, 0, 'Alternance', 'Photographe produit et portrait, je retouche tout sur Photoshop.', 'julienphoto-pp.webp', 'julienphoto-banniere.webp', 'julienphoto-projet.webp', 1, NULL),
(30, '2005-06-25', 'Dreux', 'Marketing Digital', 2, 3, 1, 0, 'Stage', 'Rédactrice web, j''écris des articles et des newsletters qui se lisent.', 'louplume-pp.webp', 'louplume-banniere.webp', 'louplume-projet.webp', 1, NULL),
(31, '2002-12-08', 'Senonches', 'Marketing Digital', 5, 2, 1, 1, 'Alternance', 'Chef de projet digital, je fais le lien entre clients, devs et designers.', NULL, NULL, NULL, 1, NULL),
(32, '2003-04-19', 'Chartres', 'Développement IA et Data', 4, 0, 0, 3, 'Alternance', 'Je déploie des applis avec Docker et j''automatise tout ce qui bouge.', 'yascloud-pp.webp', 'yascloud-banniere.webp', 'yascloud-projet.webp', 1, NULL),
(33, '2003-02-03', 'Versailles', 'Développement IA et Data', 5, 0, 0, 3, 'Stage', 'Machine learning et traitement du langage, Python du matin au soir.', 'victoria-pp.webp', 'victoria-banniere.webp', 'victoria-projet.webp', 1, NULL),
(34, '2006-01-30', 'Versailles', 'Design Création Numérique', 1, 1, 2, 0, 'Stage', 'Sound design et musique pour la vidéo et les jeux.', 'ninason-pp.webp', 'ninason-banniere.webp', 'ninason-projet.webp', 1, NULL),
(35, '2004-11-14', 'Chartres', 'Marketing Digital', 3, 3, 0, 1, 'Alternance', 'E-commerce, fiches produits et campagnes de pub en ligne.', 'karimshop-pp.webp', 'karimshop-banniere.webp', 'karimshop-projet.webp', 1, NULL),
(36, '2005-07-07', 'Paris', 'Design Création Numérique', 2, 0, 3, 1, 'Stage', 'Designer produit, je modélise et j''imprime mes prototypes en 3D.', 'oceaneobjet-pp.webp', 'oceaneobjet-banniere.webp', 'oceaneobjet-projet.webp', 1, NULL),
(37, '2006-05-16', 'Paris', 'Design Création Numérique', 1, 1, 2, 1, 'Alternance', 'Je monte des sites vitrines soignés, du design à la mise en ligne.', NULL, NULL, NULL, 1, NULL),
(38, '2004-08-29', 'Chartres', 'Marketing Digital', 3, 3, 1, 0, 'Stage', 'J''organise des événements et je fais vivre les marques sur le terrain.', 'ambreevent-pp.webp', 'ambreevent-banniere.webp', 'ambreevent-projet.webp', 1, NULL),
(39, '2005-10-10', 'Dreux', 'Développement IA et Data', 2, 0, 0, 2, 'Alternance', 'Testeur QA, je traque les bugs avant vos utilisateurs.', NULL, NULL, NULL, 1, NULL),
(40, '2003-03-27', 'Chartres', 'Design Création Numérique', 4, 1, 3, 0, 'Stage', 'Je conçois des espaces et je les présente en rendus 3D.', 'linainterieur-pp.webp', 'linainterieur-banniere.webp', 'linainterieur-projet.webp', 1, NULL),
(41, '2004-01-12', 'Chartres', 'Développement IA et Data', 3, 1, 1, 2, 'Alternance', 'Tableaux de bord et data visualisation pour aider à décider.', 'samdataviz-pp.webp', 'samdataviz-banniere.webp', 'samdataviz-projet.webp', 1, NULL),
(42, '2005-12-04', 'Chartres', 'Design Création Numérique', 2, 0, 3, 1, 'Stage', 'Animatrice 3D, je donne vie aux personnages sur Blender.', 'evaanim-pp.webp', 'evaanim-banniere.webp', 'evaanim-projet.webp', 1, NULL),
(43, '2002-06-18', 'Paris', 'Développement IA et Data', 5, 0, 1, 3, 'Alternance', 'Développeur PHP confirmé, Symfony et bases de données.', NULL, NULL, NULL, 1, NULL),
(44, '2004-04-02', 'Chartres', 'Marketing Digital', 3, 3, 1, 0, 'Alternance', 'Community manager, je gère plusieurs comptes de marques.', NULL, NULL, NULL, 1, NULL),
(45, '2007-02-20', 'Chartres', 'Design Création Numérique', 1, 0, 2, 0, 'Stage', 'Je débute en UI et je maquette mes premières applis sur Figma.', NULL, NULL, NULL, 1, NULL),
(46, '2003-09-09', 'Chartres', 'Développement IA et Data', 4, 1, 0, 3, 'Alternance', 'Data engineer, je construis des pipelines en Python et SQL.', NULL, NULL, NULL, 1, NULL),
(51, '2004-12-10', 'Chartres', 'Développement IA et Data', 2, 0, 1, 3, 'Stage', "J'aime les chats", 'rafiie-pp.webp', NULL, NULL, 1, 'https://portfolio-two-zeta-45.vercel.app/'),
(52, '2006-01-01', 'Chartres', 'Développement IA et Data', 2, 2, 1, 2, 'Stage', 'Étudiant en développement web, je crée des sites en PHP et JavaScript.', NULL, NULL, NULL, 1, 'https://codecapture.wstr.fr/Portfolio/');

INSERT INTO entreprise (user_id, adresse, siret, certifie, siteinternet, linkedin, photo) VALUES
(2, '27 rue Oberkampf, 75011 Paris', '88123456700018', 0, 'https://pixelforge.fr', NULL, 'nova-agence.webp'),
(13, '12 rue de la République, 69002 Lyon', '81234567800012', 1, 'https://lemanu-student.fr', 'https://www.linkedin.com/company/pixel-forge-exemple', 'pixel-forge.webp'),
(14, '45 avenue Jean Jaurès, 75019 Paris', '79876543200034', 0, 'https://bleucitron.fr', NULL, 'bleu-citron.webp'),
(15, '8 quai des Chartrons, 33000 Bordeaux', '84512378900056', 1, 'https://atelierbrume.fr', 'https://www.linkedin.com/company/atelier-brume-exemple', 'atelier-brume.webp'),
(50, '10 place du Temple Neuf, 67000 Strasbourg', '48794250000033', 1, 'https://www.alsacreations.fr', 'https://www.linkedin.com/company/alsacreations/', 'alsacreations.webp'),
(47, '5 rue des Arts, 67000 Strasbourg', '83456712300045', 1, 'https://studionebuleuse.fr', NULL, 'studio-nebuleuse.webp'),
(48, '18 boulevard Haussmann, 75009 Paris', '82345671200023', 1, 'https://datapulse.fr', NULL, 'datapulse.webp'),
(49, '3 place Masséna, 06000 Nice', '85674321900067', 0, 'https://agencekraft.fr', NULL, 'agence-kraft.webp');

INSERT INTO skills (competence) VALUES
('PHP'), ('SQL'), ('HTML / CSS'), ('Figma'), ('Photoshop'), ('Illustrator'),
('Python'), ('SEO'), ('Réseaux sociaux'), ('JavaScript'), ('Premiere Pro'), ('Blender'),
('API REST'), ('Docker'), ('Express.js'), ('Flutter'), ('Git'), ('MySQL'), ('Next.js'), ('Node.js'),
('Présentiel'), ('Télétravail');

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
(11, 1), (11, 10), (11, 8),
(1, 21), (2, 22), (3, 21), (3, 22), (5, 22), (6, 21), (7, 21), (7, 22), (8, 22), (10, 21), (11, 22),
(12, 4), (12, 5), (12, 6), (12, 22),
(13, 1), (13, 2), (13, 18), (13, 13), (13, 14), (13, 17), (13, 21),
(14, 8), (14, 9), (14, 21), (14, 22),
(15, 3), (15, 10), (15, 17), (15, 22),
(16, 4), (16, 6), (16, 5), (16, 21), (16, 22),
(17, 10), (17, 20), (17, 15), (17, 19), (17, 14), (17, 22),
(18, 11), (18, 12), (18, 5), (18, 21),
(19, 7), (19, 2), (19, 18), (19, 21), (19, 22),
(20, 9), (20, 5),
(21, 16), (21, 10), (21, 4), (21, 22),
(22, 6), (22, 4), (22, 8), (22, 21),
(23, 12), (23, 7), (23, 17),
(24, 6), (24, 5), (24, 22),
(25, 5), (25, 9), (25, 21),
(26, 8), (26, 9), (26, 22),
(27, 4), (27, 17), (27, 21), (27, 22),
(28, 14), (28, 17), (28, 7), (28, 22),
(29, 7), (29, 2), (29, 17), (29, 21),
(30, 11), (30, 21),
(31, 8), (31, 9), (31, 3), (31, 21),
(32, 12), (32, 4), (32, 21),
(33, 3), (33, 4), (33, 9),
(34, 9), (34, 21),
(35, 10), (35, 17), (35, 2), (35, 22),
(36, 12), (36, 5), (36, 21),
(37, 2), (37, 18), (37, 7),
(38, 12), (38, 11), (38, 22),
(39, 1), (39, 2), (39, 18), (39, 13), (39, 17), (39, 21),
(40, 9), (40, 8), (40, 5), (40, 22),
(41, 4), (41, 6),
(42, 7), (42, 2), (42, 14), (42, 21), (42, 22),
(43, 3), (43, 10), (43, 1), (43, 17), (43, 21), (43, 22),
(44, 3), (44, 10), (44, 1), (44, 17), (44, 21), (44, 22), (44, 7), (44, 2), (44, 11), (44, 9);

INSERT INTO experiences (student_id, poste, entreprise, date_debut, date_fin) VALUES
(1, 'Alternance développeur back-end', 'Mairie de Chartres', '2024-02-01', '2024-03-01'),
(2, 'Assistant directeur artistique', 'Data Wave', '2024-02-01', '2024-03-01'),
(3, 'Serveur', 'Carrefour', '2026-02-01', '2026-08-01'),
(4, 'Stage content manager', 'Imprimerie Durand', '2025-01-01', '2025-02-01'),
(4, 'Alternance chargé de marketing digital', 'Atelier Graphik', '2025-03-01', '2025-08-01'),
(5, 'Alternance développeur full-stack', 'Pixel Forge', '2026-09-01', '2026-11-01'),
(7, 'Assistant directeur artistique', 'Nova Agence', '2026-04-01', '2026-09-01'),
(7, 'Alternance webdesigner', 'Cloud Nine', '2026-08-01', '2026-10-01'),
(8, 'Stage data analyst', 'Pixel Forge', '2026-05-01', '2026-08-01'),
(9, 'Équipier polyvalent', 'Carrefour', '2026-07-01', NULL),
(9, 'Stage motion designer', 'Agence Hublot', '2024-02-01', '2024-07-01'),
(10, 'Stage chargé de communication', 'Imprimerie Durand', '2025-10-01', '2025-11-01'),
(12, 'Stage illustrateur', 'Pixel Forge', '2024-05-01', '2024-11-01'),
(13, 'Serveur', 'Centre aéré de Lucé', '2025-01-01', '2025-04-01'),
(13, 'Équipier polyvalent', 'Leclerc', '2024-04-01', '2024-06-01'),
(14, 'Assistant SEO', 'Pixel Forge', '2024-08-01', '2024-11-01'),
(15, 'Stage développeur Python', 'Crédit Agricole', '2025-06-01', '2025-10-01'),
(16, 'Vendeur (job d''été)', 'McDonald''s', '2024-04-01', '2024-09-01'),
(17, 'Équipier polyvalent', 'McDonald''s', '2025-09-01', '2026-02-01'),
(18, 'Stage illustrateur', 'Kaléido', '2026-01-01', '2026-07-01'),
(19, 'Alternance développeur back-end', 'Agence Hublot', '2024-08-01', '2024-09-01'),
(19, 'Vendeur (job d''été)', 'Leclerc', '2024-02-01', '2024-03-01'),
(22, 'Équipier polyvalent', 'Decathlon', '2026-01-01', NULL),
(22, 'Serveur', 'McDonald''s', '2026-05-01', '2026-10-01'),
(23, 'Stage graphiste', 'Cloud Nine', '2025-08-01', '2025-09-01'),
(24, 'Animateur centre de loisirs', 'Centre aéré de Lucé', '2025-08-01', '2025-10-01'),
(25, 'Caissier (CDI étudiant)', 'Decathlon', '2024-09-01', '2025-02-01'),
(25, 'Préparateur de commandes', 'Carrefour', '2026-05-01', '2026-07-01'),
(26, 'Stage content manager', 'Kaléido', '2026-06-01', '2026-11-01'),
(27, 'Assistant SEO', 'Crédit Agricole', '2024-04-01', '2024-07-01'),
(30, 'Stage UI/UX designer', 'Crédit Agricole', '2026-06-01', '2026-11-01'),
(31, 'Stage chargé de communication', 'Pixel Forge', '2024-02-01', '2024-04-01'),
(32, 'Caissier (CDI étudiant)', 'Fnac', '2024-08-01', '2024-11-01'),
(35, 'Stage data analyst', 'Cloud Nine', '2024-07-01', '2024-10-01'),
(35, 'Préparateur de commandes', 'Leclerc', '2025-07-01', '2025-08-01'),
(36, 'Vendeur (job d''été)', 'Carrefour', '2024-10-01', '2025-04-01'),
(37, 'Stage intégrateur web', 'Mairie de Chartres', '2025-03-01', '2025-05-01'),
(41, 'Stage UI/UX designer', 'Agence Hublot', '2024-04-01', '2024-06-01'),
(41, 'Vendeur (job d''été)', 'Fnac', '2025-05-01', '2025-07-01');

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
