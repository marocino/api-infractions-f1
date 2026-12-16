<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'infraction')]
class Infraction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    private ?string $raceName = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private ?string $description = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Range(min: 1, max: 12)]
    private ?int $points = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Assert\Positive]
    #[Assert\LessThanOrEqual(99999999.99)]
    private ?string $fine = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    #[ORM\ManyToOne(targetEntity: Driver::class, inversedBy: 'infractions')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Driver $driver = null;

    #[ORM\ManyToOne(targetEntity: Team::class, inversedBy: 'infractions')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Team $team = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRaceName(): ?string
    {
        return $this->raceName;
    }

    public function setRaceName(?string $raceName): static
    {
        $this->raceName = $raceName;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPoints(): ?int
    {
        return $this->points;
    }

    public function setPoints(?int $points): static
    {
        $this->points = $points;

        return $this;
    }

    public function getFine(): ?string
    {
        return $this->fine;
    }

    public function setFine(?string $fine): static
    {
        $this->fine = $fine;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getDriver(): ?Driver
    {
        return $this->driver;
    }

    public function setDriver(?Driver $driver): static
    {
        $this->driver = $driver;

        return $this;
    }

    public function getTeam(): ?Team
    {
        return $this->team;
    }

    public function setTeam(?Team $team): static
    {
        $this->team = $team;

        return $this;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'raceName' => $this->raceName,
            'description' => $this->description,
            'points' => $this->points,
            'fine' => $this->fine === null ? null : (float) $this->fine,
            'createdAt' => $this->createdAt->format(\DATE_ATOM),
            'driver' => $this->driver === null ? null : [
                'id' => $this->driver->getId(),
                'firstName' => $this->driver->getFirstName(),
                'lastName' => $this->driver->getLastName(),
                'licensePoints' => $this->driver->getLicensePoints(),
                'status' => $this->driver->getStatus(),
            ],
            'team' => $this->team === null ? null : [
                'id' => $this->team->getId(),
                'name' => $this->team->getName(),
            ],
        ];
    }
}
