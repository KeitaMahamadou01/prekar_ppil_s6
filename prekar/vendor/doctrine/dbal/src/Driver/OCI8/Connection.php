<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Driver\OCI8;

use Doctrine\DBAL\Driver\Exception;
use Doctrine\DBAL\Driver\OCI8\Exception\Error;
use Doctrine\DBAL\Driver\OCI8\Exception\SequenceDoesNotExist;
use Doctrine\DBAL\Driver\Result as ResultInterface;
use Doctrine\DBAL\Driver\ServerInfoAwareConnection;
use Doctrine\DBAL\Driver\Statement as DriverStatement;
use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\SQL\Parser;
use Doctrine\Deprecations\Deprecation;

use function addcslashes;
use function assert;
use function is_float;
use function is_int;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Driver\OCI8;

use Doctrine\DBAL\Driver\Connection as ConnectionInterface;
use Doctrine\DBAL\Driver\Exception;
use Doctrine\DBAL\Driver\Exception\IdentityColumnsNotSupported;
use Doctrine\DBAL\Driver\OCI8\Exception\Error;
use Doctrine\DBAL\SQL\Parser;

use function addcslashes;
use function assert;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use function is_resource;
use function oci_commit;
use function oci_parse;
use function oci_rollback;
use function oci_server_version;
use function preg_match;
use function str_replace;

<<<<<<< HEAD
final class Connection implements ServerInfoAwareConnection
{
    /** @var resource */
    private $connection;

    private Parser $parser;
    private ExecutionMode $executionMode;
=======
final class Connection implements ConnectionInterface
{
    private readonly Parser $parser;
    private readonly ExecutionMode $executionMode;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * @internal The connection can be only instantiated by its driver.
     *
     * @param resource $connection
     */
<<<<<<< HEAD
    public function __construct($connection)
    {
        $this->connection    = $connection;
=======
    public function __construct(private readonly mixed $connection)
    {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        $this->parser        = new Parser(false);
        $this->executionMode = new ExecutionMode();
    }

    public function getServerVersion(): string
    {
        $version = oci_server_version($this->connection);
<<<<<<< HEAD

        if ($version === false) {
            throw Error::new($this->connection);
        }
=======
        assert($version !== false);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        $result = preg_match('/\s+(\d+\.\d+\.\d+\.\d+\.\d+)\s+/', $version, $matches);
        assert($result === 1);

        return $matches[1];
    }

<<<<<<< HEAD
    /** @throws Parser\Exception */
    public function prepare(string $sql): DriverStatement
=======
    /**
     * @throws Parser\Exception
     * @throws Error
     */
    public function prepare(string $sql): Statement
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $visitor = new ConvertPositionalToNamedPlaceholders();

        $this->parser->parse($sql, $visitor);

<<<<<<< HEAD
        $statement = oci_parse($this->connection, $visitor->getSQL());
        assert(is_resource($statement));
=======
        $statement = @oci_parse($this->connection, $visitor->getSQL());

        if (! is_resource($statement)) {
            throw Error::new($this->connection);
        }
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return new Statement($this->connection, $statement, $visitor->getParameterMap(), $this->executionMode);
    }

    /**
     * @throws Exception
     * @throws Parser\Exception
     */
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
        if (is_int($value) || is_float($value)) {
            return $value;
        }

        $value = str_replace("'", "''", $value);

        return "'" . addcslashes($value, "\000\n\r\\\032") . "'";
=======
    public function quote(string $value): string
    {
        return "'" . addcslashes(str_replace("'", "''", $value), "\000\n\r\\\032") . "'";
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * @throws Exception
     * @throws Parser\Exception
     */
<<<<<<< HEAD
    public function exec(string $sql): int
=======
    public function exec(string $sql): int|string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->prepare($sql)->execute()->rowCount();
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     *
     * @param string|null $name
     *
     * @return int|false
     *
     * @throws Parser\Exception
     */
    public function lastInsertId($name = null)
    {
        if ($name === null) {
            return false;
        }

        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/issues/4687',
            'The usage of Connection::lastInsertId() with a sequence name is deprecated.',
        );

        $result = $this->query('SELECT ' . $name . '.CURRVAL FROM DUAL')->fetchOne();

        if ($result === false) {
            throw SequenceDoesNotExist::new();
        }

        return (int) $result;
    }

    public function beginTransaction(): bool
    {
        $this->executionMode->disableAutoCommit();

        return true;
    }

    public function commit(): bool
=======
    public function lastInsertId(): int|string
    {
        throw IdentityColumnsNotSupported::new();
    }

    public function beginTransaction(): void
    {
        $this->executionMode->disableAutoCommit();
    }

    public function commit(): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if (! @oci_commit($this->connection)) {
            throw Error::new($this->connection);
        }

        $this->executionMode->enableAutoCommit();
<<<<<<< HEAD

        return true;
    }

    public function rollBack(): bool
=======
    }

    public function rollBack(): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if (! oci_rollback($this->connection)) {
            throw Error::new($this->connection);
        }

        $this->executionMode->enableAutoCommit();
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
