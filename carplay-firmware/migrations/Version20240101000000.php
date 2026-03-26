<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240101000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create software_version table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE software_version (
            id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
            name VARCHAR(100) NOT NULL,
            system_version VARCHAR(100) NOT NULL,
            link VARCHAR(500) DEFAULT NULL,
            st VARCHAR(500) DEFAULT NULL,
            gd VARCHAR(500) DEFAULT NULL,
            latest BOOLEAN NOT NULL DEFAULT 0,
            is_lci BOOLEAN NOT NULL DEFAULT 0,
            lci_hw_type VARCHAR(10) DEFAULT NULL
        )');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE software_version');
    }
}
