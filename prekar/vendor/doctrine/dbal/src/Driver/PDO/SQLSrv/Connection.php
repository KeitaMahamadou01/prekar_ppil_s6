<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Driver\PDO\SQLSrv;

use Doctrine\DBAL\Driver\Middleware\AbstractConnectionMiddleware;
use Doctrine\DBAL\Driver\PDO\Connection as PDOConnection;
<<<<<<< HEAD
use Doctrine\DBAL\Driver\Statement as StatementInterface;
use Doctrine\Deprecations\Deprecation;
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use PDO;

final class Connection extends AbstractConnectionMiddleware
{
<<<<<<< HEAD
    private PDOConnection $connection;

    public function __construct(PDOConnection $connection)
    {
        parent::__construct($connection);

        $this->connection = $connection;
    }

    public function prepare(string $sql): StatementInterface
=======
    public function __construct(private readonly PDOConnection $connection)
    {
        parent::__construct($connection);
    }

    public function prepare(string $sql): Statement
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return new Statement(
            $this->connection->prepare($sql),
        );
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function lastInsertId($name = null)
    {
        if ($name === null) {
            return parent::lastInsertId($name);
        }

        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/issues/4687',
            'The usage of Connection::lastInsertId() with a sequence name is deprecated.',
        );

        $statement = $this->prepare(
            'SELECT CONVERT(VARCHAR(MAX), current_value) FROM sys.sequences WHERE name = ?',
        );
        $statement->bindValue(1, $name);

        return $statement->execute()
            ->fetchOne();
    }

=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    public function getNativeConnection(): PDO
    {
        return $this->connection->getNativeConnection();
    }
<<<<<<< HEAD

    /** @deprecated Call {@see getNativeConnection()} instead. */
    public function getWrappedConnection(): PDO
    {
        Deprecation::trigger(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/5037',
            '%s is deprecated, call getNativeConnection() instead.',
            __METHOD__,
        );

        return $this->connection->getWrappedConnection();
    }
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
