<?php

namespace App\Entity;

use App\Repository\SkladRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SkladRepository::class)]
class Sklad
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nazev = null;

    #[ORM\Column(length: 255)]
    private ?string $adresa = null;

    #[ORM\Column]
    private ?int $kapacita = null;

    #[ORM\Column(length: 255)]
    private ?string $manazer = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazev(): ?string
    {
        return $this->nazev;
    }

    public function setNazev(string $nazev): static
    {
        $this->nazev = $nazev;

        return $this;
    }

    public function getAdresa(): ?string
    {
        return $this->adresa;
    }

    public function setAdresa(string $adresa): static
    {
        $this->adresa = $adresa;

        return $this;
    }

    public function getKapacita(): ?int
    {
        return $this->kapacita;
    }

    public function setKapacita(int $kapacita): static
    {
        $this->kapacita = $kapacita;

        return $this;
    }

    public function getManazer(): ?string
    {
        return $this->manazer;
    }

    public function setManazer(string $manazer): static
    {
        $this->manazer = $manazer;

        return $this;
    }
}
