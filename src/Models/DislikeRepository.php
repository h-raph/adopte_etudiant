<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class DislikeRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function findStudentIds(int $userId): array
    {
        $query = $this->pdo->prepare("SELECT student_id FROM dislike WHERE user_id = :user_id");
        $query->execute(['user_id' => $userId]);

        return array_map('intval', $query->fetchAll(PDO::FETCH_COLUMN));
    }

    public function insert(int $userId, int $studentId): void
    {
        $query = $this->pdo->prepare("INSERT IGNORE INTO dislike (user_id, student_id) VALUES (:user_id, :student_id)");
        $query->execute(['user_id' => $userId, 'student_id' => $studentId]);
    }

    public function delete(int $userId, int $studentId): void
    {
        $query = $this->pdo->prepare("DELETE FROM dislike WHERE user_id = :user_id AND student_id = :student_id");
        $query->execute(['user_id' => $userId, 'student_id' => $studentId]);
    }

    public function deleteUser(int $userId): void
    {
        $query = $this->pdo->prepare("DELETE FROM dislike WHERE user_id = :user_id");
        $query->execute(['user_id' => $userId]);
    }
}
