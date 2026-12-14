<?php

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Etudiant.php';
require_once __DIR__ . '/Student.php';

$pdo = Database::getInstance()->getConnexion();


    $query = $pdo->query("SELECT u.nom, u.prenom, u.email, s.date_naissance, s.ville, s.formation, s.niveau,
        s.marketing, s.design, s.developpement, s.recherche, s.description, s.photo, s.disponible 
        FROM students s JOIN user u ON u.id = s.user_id");

    $students = $query->fetchAll(PDO::FETCH_ASSOC);

    $studentsObjets = [];
    foreach ($students as $row) {
        $studentsObjets[] = hydrateStudents($row);
    }

function hydrateStudents(array $row): Student
{
    $student = new Student();
    $student->setNom($row['nom']);
    $student->setPrenom($row['prenom']);
    $student->setEmail($row['email']);
    $student->setDateNaissance($row['date_naissance']);
    $student->setVille($row['ville']);
    $student->setFormation($row['formation']);
    $student->setNiveau((int) $row['niveau']);
    $student->setMarketing((int) $row['marketing']);
    $student->setDesign((int) $row['design']);
    $student->setDeveloppement((int) $row['developpement']);
    $student->setRecherche($row['recherche']);
    $student->setDescription($row['description']);
    $student->setPhoto($row['photo']);
    $student->setDisponible((bool) $row['disponible']);

    return $student;
}


   




