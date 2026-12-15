<?php

declare(strict_types=1);

namespace App\Models;

class Message
{
    private ?int $id = null;
    private int $entrepriseId = 0;
    private int $studentId = 0;
    private string $expediteur = '';
    private string $type = 'texte';
    private string $contenu = '';
    private ?string $dateEnvoi = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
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

    public function getStudentId(): int
    {
        return $this->studentId;
    }

    public function setStudentId(int $studentId): void
    {
        $this->studentId = $studentId;
    }

    public function getExpediteur(): string
    {
        return $this->expediteur;
    }

    public function setExpediteur(string $expediteur): void
    {
        $this->expediteur = $expediteur;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getContenu(): string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): void
    {
        $this->contenu = $contenu;
    }

    public function getDateEnvoi(): ?string
    {
        return $this->dateEnvoi;
    }

    public function setDateEnvoi(?string $dateEnvoi): void
    {
        $this->dateEnvoi = $dateEnvoi;
    }
}
