<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Driver\IBMDB2;

use Doctrine\DBAL\Driver\IBMDB2\Exception\ConnectionError;
use Doctrine\DBAL\Driver\IBMDB2\Exception\PrepareFailed;
use Doctrine\DBAL\Driver\IBMDB2\Exception\StatementError;
use Doctrine\DBAL\Driver\Result as ResultInterface;
use Doctrine\DBAL\Driver\ServerInfoAwareConnection;
use Doctrine\DBAL\Driver\Statement as DriverStatement;
use Doctrine\DBAL\ParameterType;
use Doctrine\Deprecations\Deprecation;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Driver\IBMDB2;

use Doctrine\DBAL\Driver\Connection as ConnectionInterface;
use Doctrine\DBAL\Driver\Exception\NoIdentityValue;
use Doctrine\DBAL\Driver\IBMDB2\Exception\ConnectionError;
use Doctrine\DBAL\Driver\IBMDB2\Exception\PrepareFailed;
use Doctrine\DBAL\Driver\IBMDB2\Exception\StatementError;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use stdClass;

use function assert;
use function db2_autocommit;
use function db2_commit;
use function db2_escape_string;
use function db2_exec;
use function db2_last_insert_id;
use function db2_num_rows;
use function db2_prepare;
use function db2_rollback;
use function db2_server_info;
use function error_get_last;

use const DB2_AUTOCOMMIT_OFF;
use const DB2_AUTOCOMMIT_ON;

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
        $serverInfo = db2_server_info($this->connection);
        assert($serverInfo instanceof stdClass);

        return $serverInfo->DBMS_VER;
    }

<<<<<<< HEAD
    public function prepare(string $sql): DriverStatement
=======
    public function prepare(string $sql): Statement
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $stmt = @db2_prepare($this->connection, $sql);

        if ($stmt === false) {
            throw PrepareFailed::new(error_get_last());
        }

        return new Statement($stmt);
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
        $value = db2_escape_string($value);

        if ($type === ParameterType::INTEGER) {
            return $value;
        }

        return "'" . $value . "'";
    }

    public function exec(string $sql): int
=======
    public function quote(string $value): string
    {
        return "'" . db2_escape_string($value) . "'";
    }

    public function exec(string $sql): int|string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $stmt = @db2_exec($this->connection, $sql);

        if ($stmt === false) {
            throw StatementError::new();
        }

<<<<<<< HEAD
        return db2_num_rows($stmt);
    }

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
        }

        return db2_last_insert_id($this->connection) ?? false;
    }

    public function beginTransaction(): bool
    {
        return db2_autocommit($this->connection, DB2_AUTOCOMMIT_OFF);
    }

    public function commit(): bool
=======
        $numRows = db2_num_rows($stmt);

        if ($numRows === false) {
            throw StatementError::new();
        }

        return $numRows;
    }

    public function lastInsertId(): string
    {
        $lastInsertId = db2_last_insert_id($this->connection);

        if ($lastInsertId === null) {
            throw NoIdentityValue::new();
        }

        return $lastInsertId;
    }

    public function beginTransaction(): void
    {
        if (db2_autocommit($this->connection, DB2_AUTOCOMMIT_OFF) !== true) {
            throw ConnectionError::new($this->connection);
        }
    }

    public function commit(): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if (! db2_commit($this->connection)) {
            throw ConnectionError::new($this->connection);
        }

<<<<<<< HEAD
        return db2_autocommit($this->connection, DB2_AUTOCOMMIT_ON);
    }

    public function rollBack(): bool
=======
        if (db2_autocommit($this->connection, DB2_AUTOCOMMIT_ON) !== true) {
            throw ConnectionError::new($this->connection);
        }
    }

    public function rollBack(): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if (! db2_rollback($this->connection)) {
            throw ConnectionError::new($this->connection);
        }

<<<<<<< HEAD
        return db2_autocommit($this->connection, DB2_AUTOCOMMIT_ON);
=======
        if (db2_autocommit($this->connection, DB2_AUTOCOMMIT_ON) !== true) {
            throw ConnectionError::new($this->connection);
        }
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /** @return resource */
    public function getNativeConnection()
    {
        return $this->connection;
    }
}
