<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\SessionForceIriRepository;
use App\Repository\SessionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: SessionForceIriRepository::class)]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['force_iri_generation' => false, 'groups' => ['read_collection']],
        )
    ]
)]
#[Groups(['read_collection'])]
class SessionForceIri
{
    public function __construct(
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        public int                $id,
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        public Structure          $structure,
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        public User               $creator,
        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        public User               $manager,
        #[ORM\Column(type: Types::DATETIMETZ_IMMUTABLE)]
        public \DateTimeImmutable $fromDate,
        #[ORM\Column(type: Types::DATETIMETZ_IMMUTABLE)]
        public \DateTimeImmutable $toDate,
    )
    {
    }
}
