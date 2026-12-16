<?php

namespace App\Controller;

use App\Entity\Driver;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class DriverController extends ApiController
{
    #[Route('/api/drivers/titular', name: 'api_drivers_titular', methods: ['GET'])]
    public function titular(EntityManagerInterface $em): JsonResponse
    {
        $drivers = $em->getRepository(Driver::class)->findBy(['titular' => true], ['lastName' => 'ASC']);

        return $this->json(array_map(function (Driver $driver) {
            $data = $driver->toArray();
            $data['team'] = [
                'id' => $driver->getTeam()->getId(),
                'name' => $driver->getTeam()->getName(),
            ];

            return $data;
        }, $drivers));
    }
}
