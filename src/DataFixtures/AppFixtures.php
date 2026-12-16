<?php

namespace App\DataFixtures;

use App\Entity\Driver;
use App\Entity\Infraction;
use App\Entity\Team;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $teamsData = [
            ['Ecurie Nord', 'Mercedes', [
                ['Lucas', 'Martin', '2016-03-20', true],
                ['Hugo', 'Bernard', '2018-04-01', true],
                ['Nathan', 'Petit', '2021-06-15', false],
            ]],
            ['Ecurie Sud', 'Ferrari', [
                ['Louis', 'Robert', '2015-05-10', true],
                ['Enzo', 'Moreau', '2019-03-24', true],
                ['Mathis', 'Simon', '2022-02-01', false],
            ]],
            ['Ecurie Est', 'Honda', [
                ['Theo', 'Laurent', '2017-07-02', true],
                ['Jules', 'Michel', '2020-09-13', true],
                ['Adrien', 'Garnier', '2023-01-08', false],
            ]],
            ['Ecurie Ouest', 'Renault', [
                ['Alexis', 'Roux', '2014-11-30', true],
                ['Maxime', 'Faure', '2019-06-18', true],
                ['Romain', 'Blanc', '2021-03-27', false],
            ]],
            ['Ecurie Centre', 'Ford', [
                ['Clement', 'Girard', '2016-08-05', true],
                ['Julien', 'Chevalier', '2018-10-12', true],
                ['Quentin', 'Lefebvre', '2024-04-19', false],
            ]],
        ];

        $teams = [];
        $drivers = [];
        foreach ($teamsData as [$name, $engineBrand, $driversData]) {
            $team = (new Team())->setName($name)->setEngineBrand($engineBrand);
            $manager->persist($team);
            $teams[] = $team;

            foreach ($driversData as [$firstName, $lastName, $startDate, $titular]) {
                $driver = (new Driver())
                    ->setFirstName($firstName)
                    ->setLastName($lastName)
                    ->setStartDate(new \DateTimeImmutable($startDate))
                    ->setTitular($titular);
                $team->addDriver($driver);
                $drivers[] = $driver;
            }
        }

        $drivers[0]->setLicensePoints(9);
        $drivers[4]->setLicensePoints(8);

        $infraction = (new Infraction())
            ->setRaceName('Grand Prix de Lyon')
            ->setDescription('Depassement dans la voie des stands')
            ->setPoints(3)
            ->setDriver($drivers[0])
            ->setCreatedAt(new \DateTimeImmutable('2026-03-14 14:30:00'));
        $manager->persist($infraction);

        $infraction = (new Infraction())
            ->setRaceName('Grand Prix de Bordeaux')
            ->setDescription('Non respect des drapeaux jaunes')
            ->setFine('2000.00')
            ->setDriver($drivers[0])
            ->setCreatedAt(new \DateTimeImmutable('2026-04-05 16:10:00'));
        $manager->persist($infraction);

        $infraction = (new Infraction())
            ->setRaceName('Grand Prix de Lyon')
            ->setDescription('Contact avec un concurrent')
            ->setPoints(4)
            ->setFine('1000.00')
            ->setDriver($drivers[4])
            ->setCreatedAt(new \DateTimeImmutable('2026-03-14 15:05:00'));
        $manager->persist($infraction);

        $infraction = (new Infraction())
            ->setRaceName('Grand Prix de Bordeaux')
            ->setDescription('Depassement des limites de piste')
            ->setFine('5000.00')
            ->setTeam($teams[1])
            ->setCreatedAt(new \DateTimeImmutable('2026-04-05 16:45:00'));
        $manager->persist($infraction);

        $admin = (new User())->setEmail('admin@example.com')->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin1234'));
        $manager->persist($admin);

        $user = (new User())->setEmail('user@example.com');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'user1234'));
        $manager->persist($user);

        $manager->flush();
    }
}
