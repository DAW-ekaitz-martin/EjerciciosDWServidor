<?php
    namespace App\Entity;

    use Doctrine\ORM\Mapping as ORM;
    
    #[ORM\Entity]
    #[ORM\Table(name: 'cursos')]
    class Curso
    {
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        private ?int $id = null;
        #[ORM\Column(length: 80, unique: true)]
        private string $nombre;
        public function __construct(string $nombre) { $this->nombre = $nombre; }
        public function getId(): ?int { return $this->id; }
        public function getNombre(): string { return $this->nombre; }
    }
?>