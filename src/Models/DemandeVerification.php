<?php

declare(strict_types=1);

namespace App\Models;

class DemandeVerification
{
    public const EN_ATTENTE = 'en_attente';
    public const ACCEPTEE = 'acceptee';
    public const REFUSEE = 'refusee';

    private ?int $id = null;
    private int $entrepriseId = 0;
    private string $message = '';
    private string $piece = '';
    private string $statut = self::EN_ATTENTE;
    private ?string $motifRefus = null;
    private ?string $bloqueJusquAu = null;
    private ?string $dateDemande = null;
    private ?string $dateTraitement = null;
    private string $pseudo = '';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getEntrepriseId(): int
    {
        return $this->entrepriseId;
    }

    public function setEntrepriseId(int $entrepriseId): void
    {
        $this->entrepriseId = $entrepriseId;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    public function getPiece(): string
    {
        return $this->piece;
    }

    public function setPiece(string $piece): void
    {
        $this->piece = $piece;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): void
    {
        $this->statut = $statut;
    }

    public function getMotifRefus(): ?string
    {
        return $this->motifRefus;
    }

    public function setMotifRefus(?string $motifRefus): void
    {
        $this->motifRefus = $motifRefus;
    }

    public function getBloqueJusquAu(): ?string
    {
        return $this->bloqueJusquAu;
    }

    public function setBloqueJusquAu(?string $bloqueJusquAu): void
    {
        $this->bloqueJusquAu = $bloqueJusquAu;
    }

    public function getDateDemande(): ?string
    {
        return $this->dateDemande;
    }

    public function setDateDemande(?string $dateDemande): void
    {
        $this->dateDemande = $dateDemande;
    }

    public function getDateTraitement(): ?string
    {
        return $this->dateTraitement;
    }

    public function setDateTraitement(?string $dateTraitement): void
    {
        $this->dateTraitement = $dateTraitement;
    }

    public function getPseudo(): string
    {
        return $this->pseudo;
    }

    public function setPseudo(string $pseudo): void
    {
        $this->pseudo = $pseudo;
    }

    public function isEnAttente(): bool
    {
        return $this->statut === self::EN_ATTENTE;
    }

    public function isBloquee(): bool
    {
        return $this->statut === self::REFUSEE && $this->bloqueJusquAu !== null && strtotime($this->bloqueJusquAu) > time();
    }
}
