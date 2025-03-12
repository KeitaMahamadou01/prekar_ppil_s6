<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\SQL\Builder;

use Doctrine\DBAL\Exception;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\SQL\Builder;

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Schema\Sequence;
use Doctrine\DBAL\Schema\Table;

use function array_merge;

final class CreateSchemaObjectsSQLBuilder
{
<<<<<<< HEAD
    private AbstractPlatform $platform;

    public function __construct(AbstractPlatform $platform)
    {
        $this->platform = $platform;
    }

    /**
     * @return list<string>
     *
     * @throws Exception
     */
=======
    public function __construct(private readonly AbstractPlatform $platform)
    {
    }

    /** @return list<string> */
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    public function buildSQL(Schema $schema): array
    {
        return array_merge(
            $this->buildNamespaceStatements($schema->getNamespaces()),
            $this->buildSequenceStatements($schema->getSequences()),
            $this->buildTableStatements($schema->getTables()),
        );
    }

    /**
     * @param string[] $namespaces
     *
     * @return list<string>
<<<<<<< HEAD
     *
     * @throws Exception
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
     */
    private function buildNamespaceStatements(array $namespaces): array
    {
        $statements = [];

        if ($this->platform->supportsSchemas()) {
            foreach ($namespaces as $namespace) {
                $statements[] = $this->platform->getCreateSchemaSQL($namespace);
            }
        }

        return $statements;
    }

    /**
     * @param Table[] $tables
     *
     * @return list<string>
<<<<<<< HEAD
     *
     * @throws Exception
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
     */
    private function buildTableStatements(array $tables): array
    {
        return $this->platform->getCreateTablesSQL($tables);
    }

    /**
     * @param Sequence[] $sequences
     *
     * @return list<string>
<<<<<<< HEAD
     *
     * @throws Exception
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
     */
    private function buildSequenceStatements(array $sequences): array
    {
        $statements = [];

        foreach ($sequences as $sequence) {
            $statements[] = $this->platform->getCreateSequenceSQL($sequence);
        }

        return $statements;
    }
}
