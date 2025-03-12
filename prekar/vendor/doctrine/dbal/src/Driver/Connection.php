<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Driver;

use Doctrine\DBAL\ParameterType;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Driver;

use Doctrine\DBAL\ServerVersionProvider;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

/**
 * Connection interface.
 * Driver connections must implement this interface.
<<<<<<< HEAD
 *
 * @method resource|object getNativeConnection()
 */
interface Connection
=======
 */
interface Connection extends ServerVersionProvider
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
{
    /**
     * Prepares a statement for execution and returns a Statement object.
     *
     * @throws Exception
     */
    public function prepare(string $sql): Statement;

    /**
     * Executes an SQL statement, returning a result set as a Statement object.
     *
     * @throws Exception
     */
    public function query(string $sql): Result;

    /**
     * Quotes a string for use in a query.
     *
     * The usage of this method is discouraged. Use prepared statements
     * or {@see AbstractPlatform::quoteStringLiteral()} instead.
<<<<<<< HEAD
     *
     * @param mixed $value
     * @param int   $type
     *
     * @return mixed
     */
    public function quote($value, $type = ParameterType::STRING);

    /**
     * Executes an SQL statement and return the number of affected rows.
     *
     * @throws Exception
     */
    public function exec(string $sql): int;

    /**
     * Returns the ID of the last inserted row or sequence value.
     *
     * @param string|null $name
     *
     * @return string|int|false
     *
     * @throws Exception
     */
    public function lastInsertId($name = null);
=======
     */
    public function quote(string $value): string;

    /**
     * Executes an SQL statement and return the number of affected rows.
     * If the number of affected rows is greater than the maximum int value (PHP_INT_MAX),
     * the number of affected rows may be returned as a string.
     *
     * @return int|numeric-string
     *
     * @throws Exception
     */
    public function exec(string $sql): int|string;

    /**
     * Returns the ID of the last inserted row.
     *
     * This method returns an integer or a string representing the value of the auto-increment column
     * from the last row inserted into the database, if any, or throws an exception if a value cannot be returned,
     * in particular when:
     *
     * - the driver does not support identity columns;
     * - the last statement dit not return an identity (caution: see note below).
     *
     * Note: if the last statement was not an INSERT to an autoincrement column, this method MAY return an ID from a
     * previous statement. DO NOT RELY ON THIS BEHAVIOR which is driver-dependent: always call this method right after
     * executing an INSERT statement.
     *
     * @throws Exception
     */
    public function lastInsertId(): int|string;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Initiates a transaction.
     *
<<<<<<< HEAD
     * @return bool TRUE on success or FALSE on failure.
     *
     * @throws Exception
     */
    public function beginTransaction();
=======
     * @throws Exception
     */
    public function beginTransaction(): void;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Commits a transaction.
     *
<<<<<<< HEAD
     * @return bool TRUE on success or FALSE on failure.
     *
     * @throws Exception
     */
    public function commit();
=======
     * @throws Exception
     */
    public function commit(): void;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Rolls back the current transaction, as initiated by beginTransaction().
     *
<<<<<<< HEAD
     * @return bool TRUE on success or FALSE on failure.
     *
     * @throws Exception
     */
    public function rollBack();
=======
     * @throws Exception
     */
    public function rollBack(): void;

    /**
     * Provides access to the native database connection.
     *
     * @return resource|object
     */
    public function getNativeConnection();
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
