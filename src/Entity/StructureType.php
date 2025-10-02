<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\StructureTypeRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: StructureTypeRepository::class)]
#[ApiResource]
class StructureType
{
    public function __construct(
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        public int    $id,
        #[ORM\Column(length: 255)]
        #[Groups(['read_collection'])]
        public string $name,
    )
    {
    }
}
