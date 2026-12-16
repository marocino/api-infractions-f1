<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'team')]
class Team
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 100)]
    private ?string $name = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 100)]
    private ?string $engineBrand = null;

    #[ORM\OneToMany(targetEntity: Driver::class, mappedBy: 'team', cascade: ['persist'])]
    private Collection $drivers;

    #[ORM\OneToMany(targetEntity: Infraction::class, mappedBy: 'team')]
    private Collection $infractions;

    public function __construct()
    {
        $this->drivers = new ArrayCollection();
        $this->infractions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getEngineBrand(): ?string
    {
        return $this->engineBrand;
    }

    public function setEngineBrand(?string $engineBrand): static
    {
        $this->engineBrand = $engineBrand;

        return $this;
    }

    public function getDrivers(): Collection
    {
        return $this->drivers;
    }

    public function addDriver(Driver $driver): static
    {
        if (!$this->drivers->contains($driver)) {
            $this->drivers->add($driver);
            $driver->setTeam($this);
        }

        return $this;
    }

    public function getInfractions(): Collection
    {
        return $this->infractions;
    }

    public function toArray(): array
    {
        $drivers = [];
        foreach ($this->drivers as $driver) {
            $drivers[] = $driver->toArray();
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'engineBrand' => $this->engineBrand,
            'drivers' => $drivers,
        ];
    }
}
