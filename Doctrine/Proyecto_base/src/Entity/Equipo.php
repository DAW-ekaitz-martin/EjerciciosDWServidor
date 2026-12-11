<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'equipo')]
class Equipo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $nombre;

    #[ORM\Column(nullable: true)]
    private ?int $socios = null;

    #[ORM\Column(nullable: true)]
    private ?int $fundacion = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $ciudad = null;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getSocios(): ?int
    {
        return $this->socios;
    }

    public function setSocios(?int $socios): void
    {
        $this->socios = $socios;
    }

    public function getFundacion(): ?int
    {
        return $this->fundacion;
    }

    public function setFundacion(?int $fundacion): void
    {
        $this->fundacion = $fundacion;
    }

    public function getCiudad(): ?string
    {
        return $this->ciudad;
    }

    public function setCiudad(?string $ciudad): void
    {
        $this->ciudad = $ciudad;
    }
}
