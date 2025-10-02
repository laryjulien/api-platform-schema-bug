<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ApiResource]
class User
{
    public function __construct(
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        public int    $id,
        #[ORM\Column(length: 255)]
        #[Groups(['read_collection'])]
        public string $firstName,
        #[ORM\Column(length: 255)]
        #[Groups(['read_collection'])]
        public string $lastName,
        #[ORM\Column(length: 255)]
        public string $email,
    )
    {
    }
}
