<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216140000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE team (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, engine_brand VARCHAR(100) NOT NULL, UNIQUE INDEX UNIQ_C4E0A61F5E237E06 (name), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE driver (id INT AUTO_INCREMENT NOT NULL, first_name VARCHAR(50) NOT NULL, last_name VARCHAR(150) NOT NULL, license_points INT NOT NULL, start_date DATE NOT NULL, titular TINYINT NOT NULL, status VARCHAR(20) NOT NULL, team_id INT NOT NULL, INDEX IDX_11667CD9296CD8AE (team_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE infraction (id INT AUTO_INCREMENT NOT NULL, race_name VARCHAR(100) NOT NULL, description LONGTEXT NOT NULL, points INT DEFAULT NULL, fine NUMERIC(10, 2) DEFAULT NULL, created_at DATETIME NOT NULL, driver_id INT DEFAULT NULL, team_id INT DEFAULT NULL, INDEX IDX_C1A458F5C3423909 (driver_id), INDEX IDX_C1A458F5296CD8AE (team_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE driver ADD CONSTRAINT FK_11667CD9296CD8AE FOREIGN KEY (team_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE infraction ADD CONSTRAINT FK_C1A458F5C3423909 FOREIGN KEY (driver_id) REFERENCES driver (id)');
        $this->addSql('ALTER TABLE infraction ADD CONSTRAINT FK_C1A458F5296CD8AE FOREIGN KEY (team_id) REFERENCES team (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE infraction DROP FOREIGN KEY FK_C1A458F5296CD8AE');
        $this->addSql('ALTER TABLE infraction DROP FOREIGN KEY FK_C1A458F5C3423909');
        $this->addSql('ALTER TABLE driver DROP FOREIGN KEY FK_11667CD9296CD8AE');
        $this->addSql('DROP TABLE infraction');
        $this->addSql('DROP TABLE driver');
        $this->addSql('DROP TABLE team');
    }
}
