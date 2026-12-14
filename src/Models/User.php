<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Un compte utilisateur (table `utilisateurs`) : les recruteurs / entreprises
 * qui se connectent pour consulter les profils et gérer leurs favoris.
 */
class User
{
    private ?int $id = null;
    private string $nom = '';
    private string $email = '';
    // Hash du mot de passe (jamais le mot de passe en clair)
    private string $motDePasse = '';
    private ?string $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int|string|null $id): self
    {
        $this->id = $id === null ? null : (int) $id;
        return $this;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getMotDePasse(): string
    {
        return $this->motDePasse;
    }

    public function setMotDePasse(string $motDePasse): self
    {
        $this->motDePasse = $motDePasse;
        return $this;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?string $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }
}
