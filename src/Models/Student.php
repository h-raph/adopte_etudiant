<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Profil étudiant (table `students`).
 * nom, prenom, pseudo et email viennent de la table `user` (jointure).
 */
class Student
{
    private ?int $id = null;
    private ?int $userId = null;
    private string $pseudo = '';
    private string $nom = '';
    private string $prenom = '';
    private string $email = '';
    private string $dateNaissance = '';
    private string $ville = '';
    private ?string $telephone = null;
    private string $formation = '';
    private int $niveau = 0;
    private int $marketing = 0;
    private int $design = 0;
    private int $developpement = 0;
    private string $recherche = '';
    private string $description = '';
    private ?string $photo = null;
    private ?string $banniere = null;
    private ?string $projet = null;
    private bool $disponible = false;
    private bool $masque = false;
    private string $role = '';
    private ?string $portfolio = null;

    public function __construct(string $nom = '', string $prenom = '', string $email = '', string $dateNaissance = '', string $ville = '', string $formation = '', int $niveau = 0, int $marketing = 0, int $design = 0, int $developpement = 0, string $recherche = '', string $description = '', ?string $photo = null, bool $disponible = false)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->dateNaissance = $dateNaissance;
        $this->ville = $ville;
        $this->formation = $formation;
        $this->niveau = $niveau;
        $this->marketing = $marketing;
        $this->design = $design;
        $this->developpement = $developpement;
        $this->recherche = $recherche;
        $this->description = $description;
        $this->photo = $photo;
        $this->disponible = $disponible;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $userId): void
    {
        $this->userId = $userId;
    }

    public function getPseudo(): string
    {
        return $this->pseudo;
    }

    public function setPseudo(string $pseudo): void
    {
        $this->pseudo = $pseudo;
    }

    /** Libellé du niveau : 1 → B1 … 4 → M1, 5 → M2 */
    public function getNiveauLabel(): string
    {
        return match ($this->niveau) {
            1, 2, 3 => 'B' . $this->niveau,
            4, 5 => 'M' . ($this->niveau - 3),
            default => '?',
        };
    }

    public function getRechercheLabel(): string
    {
        return match ($this->recherche) {
            'Alternance' => "d'une alternance",
            'Stage ou alternance' => "d'un stage ou d'une alternance",
            default => "d'un " . mb_strtolower($this->recherche),
        };
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getDateNaissance(): string
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(string $dateNaissance): void
    {
        $this->dateNaissance = $dateNaissance;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): void
    {
        $this->telephone = $telephone;
    }

    public function getVille(): string
    {
        return $this->ville;
    }

    public function setVille(string $ville): void
    {
        $this->ville = $ville;
    }

    public function getFormation(): string
    {
        return $this->formation;
    }

    public function setFormation(string $formation): void
    {
        $this->formation = $formation;
    }

    public function getNiveau(): int
    {
        return $this->niveau;
    }

    public function setNiveau(int $niveau): void
    {
        $this->niveau = $niveau;
    }

    public function getMarketing(): int
    {
        return $this->marketing;
    }

    public function setMarketing(int $marketing): void
    {
        $this->marketing = $marketing;
    }

    public function getDesign(): int
    {
        return $this->design;
    }

    public function setDesign(int $design): void
    {
        $this->design = $design;
    }

    public function getDeveloppement(): int
    {
        return $this->developpement;
    }

    public function setDeveloppement(int $developpement): void
    {
        $this->developpement = $developpement;
    }

    public function getRecherche(): string
    {
        return $this->recherche;
    }

    public function setRecherche(string $recherche): void
    {
        $this->recherche = $recherche;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): void
    {
        $this->photo = $photo;
    }

    public function getBanniere(): ?string
    {
        return $this->banniere;
    }

    public function setBanniere(?string $banniere): void
    {
        $this->banniere = $banniere;
    }

    public function getProjet(): ?string
    {
        return $this->projet;
    }

    public function setProjet(?string $projet): void
    {
        $this->projet = $projet;
    }

    public function getPortfolio(): ?string
    {
        return $this->portfolio;
    }

    public function setPortfolio(?string $portfolio): void
    {
        $this->portfolio = $portfolio;
    }

    public function isDisponible(): bool
    {
        return $this->disponible;
    }

    public function setDisponible(bool $disponible): void
    {
        $this->disponible = $disponible;
    }

    public function isMasque(): bool
    {
        return $this->masque;
    }

    public function setMasque(bool $masque): void
    {
        $this->masque = $masque;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
