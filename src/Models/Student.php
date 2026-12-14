<?php

declare(strict_types=1);

class Student
{
    private string $nom = '';
    private string $prenom = '';
    private string $email = '';
    private string $dateNaissance = '';
    private string $ville = '';
    private string $formation = '';
    private int $niveau = 0;
    private int $marketing = 0;
    private int $design = 0;
    private int $developpement = 0;
    private string $recherche = '';
    private string $description = '';
    private ?string $photo = null;
    private bool $disponible = false;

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

    public function isDisponible(): bool
    {
        return $this->disponible;
    }

    public function setDisponible(bool $disponible): void
    {
        $this->disponible = $disponible;
    }
}
