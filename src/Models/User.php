<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Un compte (table `user`). Selon son rôle, il a en plus
 * un profil dans `students` (étudiant) ou dans `entreprise`.
 */
class User
{
    public const ROLE_ETUDIANT = 'etudiant';
    public const ROLE_ENTREPRISE = 'entreprise';
    public const ROLE_ADMIN = 'admin';
    public const ROLES = [self::ROLE_ETUDIANT, self::ROLE_ENTREPRISE];

    // Fin des adresses email données par l'école : c'est elle qui identifie un étudiant
    public const DOMAINE_ETUDIANT = '@lamanu-student.fr';

    private ?int $id = null;
    private string $nom = '';
    private string $prenom = '';
    private string $pseudo = '';
    private string $email = '';
    // Hash du mot de passe (jamais le mot de passe en clair)
    private string $motDePasse = '';
    private string $role = self::ROLE_ETUDIANT;
    private ?string $dateCreation = null;
    private bool $masque = false;

    public static function estEmailEtudiant(string $email): bool
    {
        return str_ends_with(mb_strtolower($email), self::DOMAINE_ETUDIANT);
    }

    public static function rolePourEmail(string $email): string
    {
        return self::estEmailEtudiant($email) ? self::ROLE_ETUDIANT : self::ROLE_ENTREPRISE;
    }

    public function getRoleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ENTREPRISE => 'Entreprise',
            self::ROLE_ADMIN => 'Admin',
            default => 'Étudiant',
        };
    }

    public function isEtudiant(): bool
    {
        return $this->role === self::ROLE_ETUDIANT;
    }

    public function isEntreprise(): bool
    {
        return $this->role === self::ROLE_ENTREPRISE;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isMasque(): bool
    {
        return $this->masque;
    }

    public function setMasque(bool $masque): self
    {
        $this->masque = $masque;
        return $this;
    }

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

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getPseudo(): string
    {
        return $this->pseudo;
    }

    public function setPseudo(string $pseudo): self
    {
        $this->pseudo = $pseudo;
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

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): self
    {
        $this->role = $role;
        return $this;
    }

    public function getDateCreation(): ?string
    {
        return $this->dateCreation;
    }

    public function setDateCreation(?string $dateCreation): self
    {
        $this->dateCreation = $dateCreation;
        return $this;
    }
}
