<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Driver\SQLite3;

use Doctrine\DBAL\Driver\AbstractSQLiteDriver;
use Doctrine\DBAL\Driver\API\SQLite\UserDefinedFunctions;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Driver\SQLite3;

use Doctrine\DBAL\Driver\AbstractSQLiteDriver;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use SensitiveParameter;
use SQLite3;

final class Driver extends AbstractSQLiteDriver
{
    /**
     * {@inheritDoc}
     */
    public function connect(
        #[SensitiveParameter]
<<<<<<< HEAD
        array $params
    ): Connection {
        $isMemory = (bool) ($params['memory'] ?? false);
=======
        array $params,
    ): Connection {
        $isMemory = $params['memory'] ?? false;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        if (isset($params['path'])) {
            if ($isMemory) {
                throw new Exception(
                    'Invalid connection settings: specifying both parameters "path" and "memory" is ambiguous.',
                );
            }

            $filename = $params['path'];
        } elseif ($isMemory) {
            $filename = ':memory:';
        } else {
            throw new Exception(
                'Invalid connection settings: specify either the "path" or the "memory" parameter for SQLite3.',
            );
        }

        try {
            $connection = new SQLite3($filename);
        } catch (\Exception $e) {
            throw Exception::new($e);
        }

        $connection->enableExceptions(true);

<<<<<<< HEAD
        UserDefinedFunctions::register([$connection, 'createFunction']);

=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        return new Connection($connection);
    }
}
