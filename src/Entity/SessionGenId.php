<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\SessionGenIdRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: SessionGenIdRepository::class)]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['read_collection']],
        )
    ]
)]
#[Groups(['read_collection'])]
class SessionGenId
{
    public function __construct(
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        public int                $id,
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        #[ApiProperty(genId: false)]
        public Structure          $structure,
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        #[ApiProperty(genId: false)]
        public User               $creator,
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        #[ApiProperty(genId: false)]
        public User               $manager,
        #[ORM\Column(type: Types::DATETIMETZ_IMMUTABLE)]
        public \DateTimeImmutable $fromDate,
        #[ORM\Column(type: Types::DATETIMETZ_IMMUTABLE)]
        public \DateTimeImmutable $toDate,
    )
    {
    }
}
