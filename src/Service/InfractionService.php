<?php

namespace App\Service;

use App\Entity\Infraction;
use Doctrine\ORM\EntityManagerInterface;

class InfractionService
{
    public function __construct(
        private EntityManagerInterface $em,
        private SuspensionService $suspensionService,
    ) {
    }

    public function inflict(Infraction $infraction): void
    {
        $points = $infraction->getPoints();
        $driver = $infraction->getDriver();
        $team = $infraction->getTeam();

        if ($points !== null && $driver !== null) {
            if ($points > $driver->getLicensePoints()) {
                throw new \DomainException('A driver cannot have more than 12 infraction points');
            }
            $driver->setLicensePoints($driver->getLicensePoints() - $points);
        }

        if ($points !== null && $team !== null) {
            $total = $points;
            foreach ($team->getInfractions() as $previous) {
                $total += $previous->getPoints() ?? 0;
            }
            if ($total > 12) {
                throw new \DomainException('A team cannot have more than 12 infraction points');
            }
        }

        $this->em->persist($infraction);

        if ($driver !== null) {
            $this->suspensionService->check($driver);
        }

        $this->em->flush();
    }
}
