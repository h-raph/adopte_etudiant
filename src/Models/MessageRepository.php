<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

use function App\Helpers\hydrate;

class MessageRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function findConversationsEntreprise(int $entrepriseId): array
    {
        $query = $this->pdo->prepare(
            "SELECT s.id, u.pseudo AS nom, s.photo, s.disponible,
                    CONCAT(s.formation, ' - ', IF(s.niveau <= 3, CONCAT('B', s.niveau), CONCAT('M', s.niveau - 3))) AS sous_titre,
                    m.contenu, m.date_envoi, m.expediteur
             FROM messages m
             JOIN students s ON s.id = m.student_id
             JOIN `user` u ON u.id = s.user_id
             WHERE m.entreprise_id = :entreprise_id AND u.role <> 'admin'
               AND m.id = (SELECT MAX(m2.id) FROM messages m2
                           WHERE m2.entreprise_id = m.entreprise_id AND m2.student_id = m.student_id)
             ORDER BY m.date_envoi DESC, m.id DESC"
        );
        $query->execute(['entreprise_id' => $entrepriseId]);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findConversationsEtudiant(int $studentId): array
    {
        $query = $this->pdo->prepare(
            "SELECT e.id, u.pseudo AS nom, e.adresse AS sous_titre, e.certifie, e.photo,
                    m.contenu, m.date_envoi, m.expediteur,
                    EXISTS (SELECT 1 FROM favorite f
                            WHERE f.student_id = m.student_id AND f.entreprise_id = e.id AND f.sens = 1) AS favori
             FROM messages m
             JOIN entreprise e ON e.id = m.entreprise_id
             JOIN `user` u ON u.id = e.user_id
             WHERE m.student_id = :student_id
               AND m.id = (SELECT MAX(m2.id) FROM messages m2
                           WHERE m2.entreprise_id = m.entreprise_id AND m2.student_id = m.student_id)
             ORDER BY favori DESC, m.date_envoi DESC, m.id DESC"
        );
        $query->execute(['student_id' => $studentId]);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findToutesConversations(): array
    {
        $query = $this->pdo->prepare(
            "SELECT m.entreprise_id, m.student_id,
                    ue.pseudo AS entreprise, e.photo AS photo_entreprise, e.certifie,
                    us.pseudo AS etudiant, s.photo AS photo_etudiant,
                    m.contenu, m.date_envoi, m.expediteur
             FROM messages m
             JOIN entreprise e ON e.id = m.entreprise_id
             JOIN `user` ue ON ue.id = e.user_id
             JOIN students s ON s.id = m.student_id
             JOIN `user` us ON us.id = s.user_id
             WHERE m.id = (SELECT MAX(m2.id) FROM messages m2
                           WHERE m2.entreprise_id = m.entreprise_id AND m2.student_id = m.student_id)
             ORDER BY m.date_envoi DESC, m.id DESC"
        );
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findConversation(int $entrepriseId, int $studentId): array
    {
        $query = $this->pdo->prepare(
            "SELECT * FROM messages
             WHERE entreprise_id = :entreprise_id AND student_id = :student_id
             ORDER BY date_envoi, id"
        );
        $query->execute(['entreprise_id' => $entrepriseId, 'student_id' => $studentId]);

        $messages = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $messages[] = hydrate(Message::class, $ligne);
        }

        return $messages;
    }

    public function insert(Message $message): int
    {
        $query = $this->pdo->prepare(
            "INSERT INTO messages (entreprise_id, student_id, expediteur, type, contenu)
             VALUES (:entreprise_id, :student_id, :expediteur, :type, :contenu)"
        );
        $query->execute([
            'entreprise_id' => $message->getEntrepriseId(),
            'student_id' => $message->getStudentId(),
            'expediteur' => $message->getExpediteur(),
            'type' => $message->getType(),
            'contenu' => $message->getContenu(),
        ]);

        $id = (int) $this->pdo->lastInsertId();
        $message->setId($id);

        return $id;
    }
}
