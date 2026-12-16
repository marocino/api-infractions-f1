<?php

namespace App\Service;

use App\Entity\Driver;
use Psr\Log\LoggerInterface;

class SuspensionService
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    public function check(Driver $driver): void
    {
        if ($driver->getLicensePoints() < 1 && $driver->getStatus() !== Driver::STATUS_SUSPENDED) {
            $driver->setStatus(Driver::STATUS_SUSPENDED);
            $this->logger->warning('Driver suspended, no license points left', ['driverId' => $driver->getId()]);
        }
    }
}
