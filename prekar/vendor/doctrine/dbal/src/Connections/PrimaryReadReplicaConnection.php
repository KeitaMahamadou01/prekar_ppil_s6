<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Connections;

use Doctrine\Common\EventManager;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Connections;

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use Doctrine\DBAL\Configuration;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Driver;
use Doctrine\DBAL\Driver\Connection as DriverConnection;
use Doctrine\DBAL\Driver\Exception as DriverException;
use Doctrine\DBAL\DriverManager;
<<<<<<< HEAD
use Doctrine\DBAL\Event\ConnectionEventArgs;
use Doctrine\DBAL\Events;
use Doctrine\DBAL\Exception;
use Doctrine\DBAL\Statement;
use Doctrine\Deprecations\Deprecation;
=======
use Doctrine\DBAL\Exception;
use Doctrine\DBAL\Statement;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use InvalidArgumentException;
use SensitiveParameter;

use function array_rand;
<<<<<<< HEAD
=======
use function assert;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use function count;

/**
 * Primary-Replica Connection
 *
 * Connection can be used with primary-replica setups.
 *
 * Important for the understanding of this connection should be how and when
 * it picks the replica or primary.
 *
 * 1. Replica if primary was never picked before and ONLY if 'getWrappedConnection'
 *    or 'executeQuery' is used.
 * 2. Primary picked when 'executeStatement', 'insert', 'delete', 'update', 'createSavepoint',
 *    'releaseSavepoint', 'beginTransaction', 'rollback', 'commit' or 'prepare' is called.
 * 3. If Primary was picked once during the lifetime of the connection it will always get picked afterwards.
 * 4. One replica connection is randomly picked ONCE during a request.
 *
 * ATTENTION: You can write to the replica with this connection if you execute a write query without
 * opening up a transaction. For example:
 *
 *      $conn = DriverManager::getConnection(...);
 *      $conn->executeQuery("DELETE FROM table");
 *
 * Be aware that Connection#executeQuery is a method specifically for READ
 * operations only.
 *
 * Use Connection#executeStatement for any SQL statement that changes/updates
 * state in the database (UPDATE, INSERT, DELETE or DDL statements).
 *
 * This connection is limited to replica operations using the
 * Connection#executeQuery operation only, because it wouldn't be compatible
 * with the ORM or SchemaManager code otherwise. Both use all the other
 * operations in a context where writes could happen to a replica, which makes
 * this restricted approach necessary.
 *
 * You can manually connect to the primary at any time by calling:
 *
 *      $conn->ensureConnectedToPrimary();
 *
 * Instantiation through the DriverManager looks like:
 *
 * @phpstan-import-type Params from DriverManager
<<<<<<< HEAD
=======
 * @phpstan-import-type OverrideParams from DriverManager
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
 * @example
 *
 * $conn = DriverManager::getConnection(array(
 *    'wrapperClass' => 'Doctrine\DBAL\Connections\PrimaryReadReplicaConnection',
 *    'driver' => 'pdo_mysql',
 *    'primary' => array('user' => '', 'password' => '', 'host' => '', 'dbname' => ''),
 *    'replica' => array(
 *        array('user' => 'replica1', 'password' => '', 'host' => '', 'dbname' => ''),
 *        array('user' => 'replica2', 'password' => '', 'host' => '', 'dbname' => ''),
 *    )
 * ));
 *
 * You can also pass 'driverOptions' and any other documented option to each of this drivers
 * to pass additional information.
 */
class PrimaryReadReplicaConnection extends Connection
{
    /**
     * Primary and Replica connection (one of the randomly picked replicas).
     *
<<<<<<< HEAD
     * @var DriverConnection[]|null[]
     */
    protected $connections = ['primary' => null, 'replica' => null];
=======
     * @var array<string, DriverConnection|null>
     */
    protected array $connections = ['primary' => null, 'replica' => null];
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * You can keep the replica connection and then switch back to it
     * during the request if you know what you are doing.
<<<<<<< HEAD
     *
     * @var bool
     */
    protected $keepReplica = false;
=======
     */
    protected bool $keepReplica = false;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Creates Primary Replica Connection.
     *
     * @internal The connection can be only instantiated by the driver manager.
     *
<<<<<<< HEAD
     * @param array<string,mixed> $params
     * @phpstan-param Params $params
     *
     * @throws Exception
     * @throws InvalidArgumentException
     */
    public function __construct(
        array $params,
        Driver $driver,
        ?Configuration $config = null,
        ?EventManager $eventManager = null
    ) {
=======
     * @param array<string, mixed> $params
     * @phpstan-param Params $params
     */
    public function __construct(array $params, Driver $driver, ?Configuration $config = null)
    {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        if (! isset($params['replica'], $params['primary'])) {
            throw new InvalidArgumentException('primary or replica configuration missing');
        }

        if (count($params['replica']) === 0) {
            throw new InvalidArgumentException('You have to configure at least one replica.');
        }

        if (isset($params['driver'])) {
            $params['primary']['driver'] = $params['driver'];

            foreach ($params['replica'] as $replicaKey => $replica) {
                $params['replica'][$replicaKey]['driver'] = $params['driver'];
            }
        }

<<<<<<< HEAD
        $this->keepReplica = (bool) ($params['keepReplica'] ?? false);

        parent::__construct($params, $driver, $config, $eventManager);
=======
        $this->keepReplica = ! empty($params['keepReplica']);

        parent::__construct($params, $driver, $config);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * Checks if the connection is currently towards the primary or not.
     */
    public function isConnectedToPrimary(): bool
    {
        return $this->_conn !== null && $this->_conn === $this->connections['primary'];
    }

<<<<<<< HEAD
    /**
     * @param string|null $connectionName
     *
     * @return bool
     */
    public function connect($connectionName = null)
=======
    public function connect(?string $connectionName = null): DriverConnection
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($connectionName !== null) {
            throw new InvalidArgumentException(
                'Passing a connection name as first argument is not supported anymore.'
                    . ' Use ensureConnectedToPrimary()/ensureConnectedToReplica() instead.',
            );
        }

        return $this->performConnect();
    }

<<<<<<< HEAD
    protected function performConnect(?string $connectionName = null): bool
    {
        $requestedConnectionChange = ($connectionName !== null);
        $connectionName            = $connectionName ?? 'replica';
=======
    protected function performConnect(?string $connectionName = null): DriverConnection
    {
        $requestedConnectionChange = ($connectionName !== null);
        $connectionName          ??= 'replica';
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        if ($connectionName !== 'replica' && $connectionName !== 'primary') {
            throw new InvalidArgumentException('Invalid option to connect(), only primary or replica allowed.');
        }

        // If we have a connection open, and this is not an explicit connection
        // change request, then abort right here, because we are already done.
        // This prevents writes to the replica in case of "keepReplica" option enabled.
        if ($this->_conn !== null && ! $requestedConnectionChange) {
<<<<<<< HEAD
            return false;
=======
            return $this->_conn;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        }

        $forcePrimaryAsReplica = false;

        if ($this->getTransactionNestingLevel() > 0) {
            $connectionName        = 'primary';
            $forcePrimaryAsReplica = true;
        }

        if (isset($this->connections[$connectionName])) {
            $this->_conn = $this->connections[$connectionName];

            if ($forcePrimaryAsReplica && ! $this->keepReplica) {
                $this->connections['replica'] = $this->_conn;
            }

<<<<<<< HEAD
            return false;
=======
            return $this->_conn;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        }

        if ($connectionName === 'primary') {
            $this->connections['primary'] = $this->_conn = $this->connectTo($connectionName);

            // Set replica connection to primary to avoid invalid reads
            if (! $this->keepReplica) {
                $this->connections['replica'] = $this->connections['primary'];
            }
        } else {
            $this->connections['replica'] = $this->_conn = $this->connectTo($connectionName);
        }

<<<<<<< HEAD
        if ($this->_eventManager->hasListeners(Events::postConnect)) {
            Deprecation::trigger(
                'doctrine/dbal',
                'https://github.com/doctrine/dbal/issues/5784',
                'Subscribing to %s events is deprecated. Implement a middleware instead.',
                Events::postConnect,
            );

            $eventArgs = new ConnectionEventArgs($this);
            $this->_eventManager->dispatchEvent(Events::postConnect, $eventArgs);
        }

        return true;
=======
        return $this->_conn;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * Connects to the primary node of the database cluster.
     *
     * All following statements after this will be executed against the primary node.
     */
<<<<<<< HEAD
    public function ensureConnectedToPrimary(): bool
    {
        return $this->performConnect('primary');
=======
    public function ensureConnectedToPrimary(): void
    {
        $this->performConnect('primary');
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * Connects to a replica node of the database cluster.
     *
     * All following statements after this will be executed against the replica node,
     * unless the keepReplica option is set to false and a primary connection
     * was already opened.
     */
<<<<<<< HEAD
    public function ensureConnectedToReplica(): bool
    {
        return $this->performConnect('replica');
=======
    public function ensureConnectedToReplica(): void
    {
        $this->performConnect('replica');
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * Connects to a specific connection.
     *
<<<<<<< HEAD
     * @param string $connectionName
     *
     * @return DriverConnection
     *
     * @throws Exception
     */
    protected function connectTo($connectionName)
    {
        $params = $this->getParams();

        $connectionParams = $this->chooseConnectionConfiguration($connectionName, $params);

        try {
            return $this->_driver->connect($connectionParams);
=======
     * @throws Exception
     */
    protected function connectTo(string $connectionName): DriverConnection
    {
        $params = $this->getParams();
        assert(isset($params['primary']));

        if ($connectionName === 'primary') {
            $connectionParams = $params['primary'];
        } else {
            assert(isset($params['replica']));
            $connectionParams = $this->chooseReplicaConnectionParameters($params['primary'], $params['replica']);
        }

        try {
            return $this->driver->connect($connectionParams);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        } catch (DriverException $e) {
            throw $this->convertException($e);
        }
    }

    /**
<<<<<<< HEAD
     * @param string  $connectionName
     * @param mixed[] $params
     *
     * @return mixed
     */
    protected function chooseConnectionConfiguration(
        $connectionName,
        #[SensitiveParameter]
        $params
    ) {
        if ($connectionName === 'primary') {
            return $params['primary'];
        }

        $config = $params['replica'][array_rand($params['replica'])];

        if (! isset($config['charset']) && isset($params['primary']['charset'])) {
            $config['charset'] = $params['primary']['charset'];
        }

        return $config;
=======
     * @param OverrideParams        $primary
     * @param array<OverrideParams> $replicas
     *
     * @return array<string, mixed>
     * @phpstan-return OverrideParams
     */
    protected function chooseReplicaConnectionParameters(
        #[SensitiveParameter]
        array $primary,
        #[SensitiveParameter]
        array $replicas,
    ): array {
        $params = $replicas[array_rand($replicas)];

        if (! isset($params['charset']) && isset($primary['charset'])) {
            $params['charset'] = $primary['charset'];
        }

        return $params;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * {@inheritDoc}
     */
<<<<<<< HEAD
    public function executeStatement($sql, array $params = [], array $types = [])
=======
    public function executeStatement(string $sql, array $params = [], array $types = []): int|string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->ensureConnectedToPrimary();

        return parent::executeStatement($sql, $params, $types);
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function beginTransaction()
    {
        $this->ensureConnectedToPrimary();

        return parent::beginTransaction();
    }

    /**
     * {@inheritDoc}
     */
    public function commit()
    {
        $this->ensureConnectedToPrimary();

        return parent::commit();
    }

    /**
     * {@inheritDoc}
     */
    public function rollBack()
    {
        $this->ensureConnectedToPrimary();

        return parent::rollBack();
    }

    /**
     * {@inheritDoc}
     */
    public function close()
=======
    public function beginTransaction(): void
    {
        $this->ensureConnectedToPrimary();

        parent::beginTransaction();
    }

    public function commit(): void
    {
        $this->ensureConnectedToPrimary();

        parent::commit();
    }

    public function rollBack(): void
    {
        $this->ensureConnectedToPrimary();

        parent::rollBack();
    }

    public function close(): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        unset($this->connections['primary'], $this->connections['replica']);

        parent::close();

        $this->_conn       = null;
        $this->connections = ['primary' => null, 'replica' => null];
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function createSavepoint($savepoint)
=======
    public function createSavepoint(string $savepoint): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->ensureConnectedToPrimary();

        parent::createSavepoint($savepoint);
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function releaseSavepoint($savepoint)
=======
    public function releaseSavepoint(string $savepoint): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->ensureConnectedToPrimary();

        parent::releaseSavepoint($savepoint);
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function rollbackSavepoint($savepoint)
=======
    public function rollbackSavepoint(string $savepoint): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->ensureConnectedToPrimary();

        parent::rollbackSavepoint($savepoint);
    }

    public function prepare(string $sql): Statement
    {
        $this->ensureConnectedToPrimary();

        return parent::prepare($sql);
    }
}
