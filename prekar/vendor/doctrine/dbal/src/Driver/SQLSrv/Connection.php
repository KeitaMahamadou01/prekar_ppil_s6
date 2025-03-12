<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Driver\SQLSrv;

use Doctrine\DBAL\Driver\Result as ResultInterface;
use Doctrine\DBAL\Driver\ServerInfoAwareConnection;
use Doctrine\DBAL\Driver\SQLSrv\Exception\Error;
use Doctrine\DBAL\Driver\Statement as DriverStatement;
use Doctrine\DBAL\ParameterType;
use Doctrine\Deprecations\Deprecation;

use function is_float;
use function is_int;
use function sprintf;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Driver\SQLSrv;

use Doctrine\DBAL\Driver\Connection as ConnectionInterface;
use Doctrine\DBAL\Driver\Exception\NoIdentityValue;
use Doctrine\DBAL\Driver\SQLSrv\Exception\Error;

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use function sqlsrv_begin_transaction;
use function sqlsrv_commit;
use function sqlsrv_query;
use function sqlsrv_rollback;
use function sqlsrv_rows_affected;
use function sqlsrv_server_info;
use function str_replace;

<<<<<<< HEAD
final class Connection implements ServerInfoAwareConnection
{
    /** @var resource */
    private $connection;

=======
final class Connection implements ConnectionInterface
{
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    /**
     * @internal The connection can be only instantiated by its driver.
     *
     * @param resource $connection
     */
<<<<<<< HEAD
    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    /**
     * {@inheritDoc}
     */
    public function getServerVersion()
=======
    public function __construct(private readonly mixed $connection)
    {
    }

    public function getServerVersion(): string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $serverInfo = sqlsrv_server_info($this->connection);

        return $serverInfo['SQLServerVersion'];
    }

<<<<<<< HEAD
    public function prepare(string $sql): DriverStatement
=======
    public function prepare(string $sql): Statement
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return new Statement($this->connection, $sql);
    }

<<<<<<< HEAD
    public function query(string $sql): ResultInterface
=======
    public function query(string $sql): Result
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->prepare($sql)->execute();
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function quote($value, $type = ParameterType::STRING)
    {
        if (is_int($value)) {
            return $value;
        }

        if (is_float($value)) {
            return sprintf('%F', $value);
        }

=======
    public function quote(string $value): string
    {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        return "'" . str_replace("'", "''", $value) . "'";
    }

    public function exec(string $sql): int
    {
        $stmt = sqlsrv_query($this->connection, $sql);

        if ($stmt === false) {
            throw Error::new();
        }

        $rowsAffected = sqlsrv_rows_affected($stmt);

        if ($rowsAffected === false) {
            throw Error::new();
        }

        return $rowsAffected;
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function lastInsertId($name = null)
    {
        if ($name !== null) {
            Deprecation::triggerIfCalledFromOutside(
                'doctrine/dbal',
                'https://github.com/doctrine/dbal/issues/4687',
                'The usage of Connection::lastInsertId() with a sequence name is deprecated.',
            );

            $result = $this->prepare('SELECT CONVERT(VARCHAR(MAX), current_value) FROM sys.sequences WHERE name = ?')
                ->execute([$name]);
        } else {
            $result = $this->query('SELECT @@IDENTITY');
        }

        return $result->fetchOne();
    }

    public function beginTransaction(): bool
=======
    public function lastInsertId(): int|string
    {
        $result = $this->query('SELECT @@IDENTITY');

        $lastInsertId = $result->fetchOne();

        if ($lastInsertId === null) {
            throw NoIdentityValue::new();
        }

        return $lastInsertId;
    }

    public function beginTransaction(): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if (! sqlsrv_begin_transaction($this->connection)) {
            throw Error::new();
        }
<<<<<<< HEAD

        return true;
    }

    public function commit(): bool
=======
    }

    public function commit(): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if (! sqlsrv_commit($this->connection)) {
            throw Error::new();
        }
<<<<<<< HEAD

        return true;
    }

    public function rollBack(): bool
=======
    }

    public function rollBack(): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if (! sqlsrv_rollback($this->connection)) {
            throw Error::new();
        }
<<<<<<< HEAD

        return true;
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /** @return resource */
    public function getNativeConnection()
    {
        return $this->connection;
    }
}
