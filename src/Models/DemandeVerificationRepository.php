<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

use function App\Helpers\hydrate;

class DemandeVerificationRepository
{
    private const SELECT = "SELECT d.*, u.pseudo
                            FROM demandes_verification d
                            JOIN entreprise e ON e.id = d.entreprise_id
                            JOIN `user` u ON u.id = e.user_id";

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function findDerniere(int $entrepriseId): ?DemandeVerification
    {
        $query = $this->pdo->prepare(self::SELECT . " WHERE d.entreprise_id = :entreprise_id ORDER BY d.id DESC LIMIT 1");
        $query->execute(['entreprise_id' => $entrepriseId]);
        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne ? hydrate(DemandeVerification::class, $ligne) : null;
    }

    public function findById(int $id): ?DemandeVerification
    {
        $query = $this->pdo->prepare(self::SELECT . " WHERE d.id = :id");
        $query->execute(['id' => $id]);
        $ligne = $query->fetch(PDO::FETCH_ASSOC);

        return $ligne ? hydrate(DemandeVerification::class, $ligne) : null;
    }

    public function findEnAttente(): array
    {
        $query = $this->pdo->prepare(self::SELECT . " WHERE d.statut = 'en_attente' ORDER BY d.date_demande");
        $query->execute();

        $demandes = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $demandes[] = hydrate(DemandeVerification::class, $ligne);
        }
        return $demandes;
    }

    public function findTraitees(int $limite = 20): array
    {
        $query = $this->pdo->prepare(self::SELECT . " WHERE d.statut <> 'en_attente' ORDER BY d.date_traitement DESC LIMIT :limite");
        $query->bindValue(':limite', $limite, PDO::PARAM_INT);
        $query->execute();

        $demandes = [];
        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $demandes[] = hydrate(DemandeVerification::class, $ligne);
        }
        return $demandes;
    }

    public function countEnAttente(): int
    {
        $query = $this->pdo->prepare("SELECT COUNT(*) FROM demandes_verification WHERE statut = 'en_attente'");
        $query->execute();

        return (int) $query->fetchColumn();
    }

    public function findPiecesEntreprise(int $entrepriseId): array
    {
        $query = $this->pdo->prepare("SELECT piece FROM demandes_verification WHERE entreprise_id = :entreprise_id");
        $query->execute(['entreprise_id' => $entrepriseId]);

        return $query->fetchAll(PDO::FETCH_COLUMN);
    }

    public function insert(int $entrepriseId, string $message, string $piece): int
    {
        $query = $this->pdo->prepare(
            "INSERT INTO demandes_verification (entreprise_id, message, piece) VALUES (:entreprise_id, :message, :piece)"
        );
        $query->execute(['entreprise_id' => $entrepriseId, 'message' => $message, 'piece' => $piece]);

        return (int) $this->pdo->lastInsertId();
    }

    public function accepter(int $id): void
    {
        $query = $this->pdo->prepare(
            "UPDATE demandes_verification SET statut = 'acceptee', date_traitement = NOW() WHERE id = :id AND statut = 'en_attente'"
        );
        $query->execute(['id' => $id]);
    }

    public function refuser(int $id, string $motif, ?string $bloqueJusquAu): void
    {
        $query = $this->pdo->prepare(
            "UPDATE demandes_verification
             SET statut = 'refusee', motif_refus = :motif, bloque_jusqu_au = :bloque, date_traitement = NOW()
             WHERE id = :id AND statut = 'en_attente'"
        );
        $query->execute(['motif' => $motif, 'bloque' => $bloqueJusquAu, 'id' => $id]);
    }
}
