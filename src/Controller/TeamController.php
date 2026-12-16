<?php

namespace App\Controller;

use App\Entity\Driver;
use App\Entity\Team;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class TeamController extends ApiController
{
    #[Route('/api/teams', name: 'api_teams_list', methods: ['GET'])]
    public function list(EntityManagerInterface $em): JsonResponse
    {
        $teams = $em->getRepository(Team::class)->findBy([], ['id' => 'ASC']);

        return $this->json(array_map(fn (Team $team) => $team->toArray(), $teams));
    }

    #[Route('/api/teams/{id}/drivers', name: 'api_teams_update_drivers', requirements: ['id' => '\d{1,9}'], methods: ['PUT'])]
    public function updateDrivers(int $id, Request $request, EntityManagerInterface $em, ValidatorInterface $validator): JsonResponse
    {
        $team = $em->getRepository(Team::class)->find($id);
        if ($team === null) {
            return $this->json(['error' => 'Team not found'], 404);
        }

        $entries = $request->toArray()['drivers'] ?? null;
        if (!is_array($entries) || $entries === []) {
            return $this->json(['error' => 'drivers must be a non-empty list'], 400);
        }

        foreach ($entries as $entry) {
            if (!is_array($entry)) {
                return $this->json(['error' => 'Each driver must be an object'], 400);
            }

            if (array_key_exists('id', $entry)) {
                $driverId = self::toId($entry['id']);
                $driver = $driverId === null ? null : $em->getRepository(Driver::class)->find($driverId);
                if ($driver === null || $driver->getTeam() !== $team) {
                    return $this->json(['error' => 'Driver not found in this team'], 404);
                }
            } else {
                $driver = new Driver();
                $team->addDriver($driver);
            }

            if (array_key_exists('firstName', $entry)) {
                $driver->setFirstName(self::stringOrNull($entry['firstName']));
            }
            if (array_key_exists('lastName', $entry)) {
                $driver->setLastName(self::stringOrNull($entry['lastName']));
            }
            if (array_key_exists('startDate', $entry)) {
                $driver->setStartDate(self::toDate($entry['startDate']));
            }
            if (array_key_exists('titular', $entry)) {
                if (!is_bool($entry['titular'])) {
                    return $this->json(['error' => 'titular must be true or false'], 400);
                }
                $driver->setTitular($entry['titular']);
            }
        }

        $details = [];
        foreach ($team->getDrivers() as $driver) {
            foreach ($validator->validate($driver) as $violation) {
                $details[] = $violation->getPropertyPath().': '.$violation->getMessage();
            }
        }
        if ($details !== []) {
            return $this->json(['error' => 'Validation failed', 'details' => $details], 422);
        }

        if (count($team->getDrivers()) > 3) {
            return $this->json(['error' => 'A team cannot have more than 3 drivers'], 422);
        }

        $titulars = 0;
        foreach ($team->getDrivers() as $driver) {
            if ($driver->isTitular()) {
                ++$titulars;
            }
        }
        if ($titulars > 2) {
            return $this->json(['error' => 'A team cannot have more than 2 titular drivers'], 422);
        }

        $em->flush();

        return $this->json($team->toArray());
    }
}
