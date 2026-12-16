<?php

namespace App\Controller;

use App\Entity\Driver;
use App\Entity\Infraction;
use App\Entity\Team;
use App\Service\InfractionService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class InfractionController extends ApiController
{
    #[Route('/api/infractions', name: 'api_infractions_list', methods: ['GET'])]
    public function list(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $qb = $em->getRepository(Infraction::class)->createQueryBuilder('i')
            ->leftJoin('i.team', 't')->addSelect('t')
            ->leftJoin('i.driver', 'd')->addSelect('d')
            ->orderBy('i.createdAt', 'DESC');

        $teamParam = $request->query->get('teamId');
        if ($teamParam !== null) {
            $teamId = self::toId($teamParam);
            if ($teamId === null) {
                return $this->json(['error' => 'teamId must be a positive integer'], 400);
            }
            $qb->andWhere('t.id = :teamId')->setParameter('teamId', $teamId);
        }

        $driverParam = $request->query->get('driverId');
        if ($driverParam !== null) {
            $driverId = self::toId($driverParam);
            if ($driverId === null) {
                return $this->json(['error' => 'driverId must be a positive integer'], 400);
            }
            $qb->andWhere('d.id = :driverId')->setParameter('driverId', $driverId);
        }

        $dateParam = $request->query->get('date');
        if ($dateParam !== null) {
            $day = self::toDate($dateParam);
            if ($day === null) {
                return $this->json(['error' => 'date must use the format YYYY-MM-DD'], 400);
            }
            $qb->andWhere('i.createdAt >= :start')
                ->andWhere('i.createdAt < :end')
                ->setParameter('start', $day)
                ->setParameter('end', $day->modify('+1 day'));
        }

        $infractions = $qb->getQuery()->getResult();

        return $this->json(array_map(fn (Infraction $infraction) => $infraction->toArray(), $infractions));
    }

    #[Route('/api/infractions', name: 'api_infractions_create', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function create(Request $request, EntityManagerInterface $em, ValidatorInterface $validator, InfractionService $infractionService): JsonResponse
    {
        $data = $request->toArray();

        $driverParam = $data['driverId'] ?? null;
        $teamParam = $data['teamId'] ?? null;
        if (($driverParam === null) === ($teamParam === null)) {
            return $this->json(['error' => 'Give either driverId or teamId'], 400);
        }

        $points = $data['points'] ?? null;
        $fine = $data['fine'] ?? null;
        if ($points === null && $fine === null) {
            return $this->json(['error' => 'Give points, fine or both'], 400);
        }
        if ($points !== null && !is_int($points)) {
            return $this->json(['error' => 'points must be an integer'], 400);
        }
        if ($fine !== null && (!is_numeric($fine) || !is_finite((float) $fine))) {
            return $this->json(['error' => 'fine must be a number'], 400);
        }

        $infraction = (new Infraction())
            ->setRaceName(self::stringOrNull($data['raceName'] ?? null))
            ->setDescription(self::stringOrNull($data['description'] ?? null))
            ->setPoints($points)
            ->setFine($fine === null ? null : (string) $fine);

        if ($driverParam !== null) {
            $driverId = self::toId($driverParam);
            if ($driverId === null) {
                return $this->json(['error' => 'driverId must be a positive integer'], 400);
            }
            $driver = $em->getRepository(Driver::class)->find($driverId);
            if ($driver === null) {
                return $this->json(['error' => 'Driver not found'], 404);
            }
            $infraction->setDriver($driver);
        }

        if ($teamParam !== null) {
            $teamId = self::toId($teamParam);
            if ($teamId === null) {
                return $this->json(['error' => 'teamId must be a positive integer'], 400);
            }
            $team = $em->getRepository(Team::class)->find($teamId);
            if ($team === null) {
                return $this->json(['error' => 'Team not found'], 404);
            }
            $infraction->setTeam($team);
        }

        $details = [];
        foreach ($validator->validate($infraction) as $violation) {
            $details[] = $violation->getPropertyPath().': '.$violation->getMessage();
        }
        if ($details !== []) {
            return $this->json(['error' => 'Validation failed', 'details' => $details], 422);
        }

        try {
            $infractionService->inflict($infraction);
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }

        return $this->json($infraction->toArray(), 201);
    }
}
