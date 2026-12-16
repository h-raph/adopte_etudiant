<?php

declare(strict_types=1);

namespace App\Models;

/** Profil entreprise (table `entreprise`), lié à un compte `user`. */
class Entreprise
{
    private ?int $id = null;
    private ?int $userId = null;
    private string $adresse = '';
    private string $siret = '';
    private bool $certifie = false;
    private ?string $siteinternet = null;
    private ?string $linkedin = null;
    private ?string $banniere = null;
    private ?string $dateCreation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $userId): self
    {
        $this->userId = $userId;
        return $this;
    }

    public function getAdresse(): string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): self
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getSiret(): string
    {
        return $this->siret;
    }

    public function setSiret(string $siret): self
    {
        $this->siret = $siret;
        return $this;
    }

    public function isCertifie(): bool
    {
        return $this->certifie;
    }

    public function setCertifie(bool $certifie): self
    {
        $this->certifie = $certifie;
        return $this;
    }

    public function getLinkedin(): ?string
    {
        return $this->linkedin;
    }

    public function setLinkedin(?string $linkedin): self
    {
        $this->linkedin = $linkedin;
        return $this;
    }

    public function getSiteinternet(): ?string
    {
        return $this->siteinternet;
    }

    public function setSiteinternet(?string $siteinternet): self
    {
        $this->siteinternet = $siteinternet;
        return $this;
    }

    public function getBanniere(): ?string
    {
        return $this->banniere;
    }

    public function setBanniere(?string $banniere): self
    {
        $this->banniere = $banniere;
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
