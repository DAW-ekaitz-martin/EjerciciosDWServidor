<?php
declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'jugador_bidireccional')]
class JugadorBidireccional
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $nombre;

    #[ORM\Column(nullable: true)]
    private ?int $edad = null;

    #[ORM\ManyToOne(targetEntity: EquipoBidireccional::class, inversedBy: 'jugadores')]
    #[ORM\JoinColumn(name: 'equipo_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
    private ?EquipoBidireccional $equipo = null;

    public function __construct(string $nombre, ?int $edad = null)
    {
        $this->nombre = $nombre;
        $this->edad = $edad;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEdad(): ?int
    {
        return $this->edad;
    }

    public function getEquipo(): ?EquipoBidireccional
    {
        return $this->equipo;
    }

    public function setEquipo(?EquipoBidireccional $equipo): void
    {
        if ($this->equipo === $equipo) {
            return;
        }

        $anterior = $this->equipo;
        $this->equipo = $equipo;
        $anterior?->removeJugador($this);
        $equipo?->addJugador($this);
    }
}
