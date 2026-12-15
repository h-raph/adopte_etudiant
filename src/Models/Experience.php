<?php

declare(strict_types=1);

namespace App\Models;

/** Expérience professionnelle d'un étudiant (table `experiences`). */
class Experience
{
    public const MOIS = [
        1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin',
        7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre',
    ];

    private ?int $id = null;
    private ?int $studentId = null;
    private string $poste = '';
    private string $entreprise = '';
    private string $dateDebut = '';
    private ?string $dateFin = null;

    /** « Depuis septembre 2026 » ou « Avril 2026 – juin 2026 » */
    public function getPeriode(): string
    {
        if ($this->dateFin === null) {
            return 'Depuis ' . self::moisAnnee($this->dateDebut);
        }

        return ucfirst(self::moisAnnee($this->dateDebut)) . ' – ' . self::moisAnnee($this->dateFin);
    }

    private static function moisAnnee(string $date): string
    {
        [$annee, $mois] = explode('-', $date);

        return self::MOIS[(int) $mois] . ' ' . $annee;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getStudentId(): ?int
    {
        return $this->studentId;
    }

    public function setStudentId(?int $studentId): void
    {
        $this->studentId = $studentId;
    }

    public function getPoste(): string
    {
        return $this->poste;
    }

    public function setPoste(string $poste): void
    {
        $this->poste = $poste;
    }

    public function getEntreprise(): string
    {
        return $this->entreprise;
    }

    public function setEntreprise(string $entreprise): void
    {
        $this->entreprise = $entreprise;
    }

    public function getDateDebut(): string
    {
        return $this->dateDebut;
    }

    public function setDateDebut(string $dateDebut): void
    {
        $this->dateDebut = $dateDebut;
    }

    public function getDateFin(): ?string
    {
        return $this->dateFin;
    }

    public function setDateFin(?string $dateFin): void
    {
        $this->dateFin = $dateFin;
    }
}
