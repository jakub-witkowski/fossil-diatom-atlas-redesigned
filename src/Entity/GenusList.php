<?php

namespace App\Entity;

use App\Repository\GenusListRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GenusListRepository::class)]
class GenusList
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $genusName = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGenusName(): ?string
    {
        return $this->genusName;
    }

    public function setGenusName(string $genusName): static
    {
        $this->genusName = $genusName;

        return $this;
    }
}
