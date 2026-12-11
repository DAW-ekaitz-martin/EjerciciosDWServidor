<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'equipo_bidireccional')]
class EquipoBidireccional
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

    /** @var Collection<int, JugadorBidireccional> */
    #[ORM\OneToMany(targetEntity: JugadorBidireccional::class, mappedBy: 'equipo')]
    private Collection $jugadores;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
        $this->jugadores = new ArrayCollection();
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

    /** @return Collection<int, JugadorBidireccional> */
    public function getJugadores(): Collection
    {
        return $this->jugadores;
    }

    public function addJugador(JugadorBidireccional $jugador): void
    {
        if (!$this->jugadores->contains($jugador)) {
            $this->jugadores->add($jugador);
            $jugador->setEquipo($this);
        }
    }

    public function removeJugador(JugadorBidireccional $jugador): void
    {
        if ($this->jugadores->removeElement($jugador) && $jugador->getEquipo() === $this) {
            $jugador->setEquipo(null);
        }
    }
}
