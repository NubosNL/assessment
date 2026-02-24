<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $productNaam = null;

    #[ORM\Column]
    private ?float $prijs = null;

    #[ORM\Column]
    private ?int $voorraad = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $beschrijving = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProductNaam(): ?string
    {
        return $this->productNaam;
    }

    public function setProductNaam(string $productNaam): static
    {
        $this->productNaam = $productNaam;

        return $this;
    }

    public function getPrijs(): ?float
    {
        return $this->prijs;
    }

    public function setPrijs(float $prijs): static
    {
        $this->prijs = $prijs;

        return $this;
    }

    public function getVoorraad(): ?int
    {
        return $this->voorraad;
    }

    public function setVoorraad(int $voorraad): static
    {
        $this->voorraad = $voorraad;

        return $this;
    }

    public function getBeschrijving(): ?string
    {
        return $this->beschrijving;
    }

    public function setBeschrijving(string $beschrijving): static
    {
        $this->beschrijving = $beschrijving;

        return $this;
    }
}
