<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Driver\API\SQLite;

use Doctrine\DBAL\Driver\API\ExceptionConverter as ExceptionConverterInterface;
use Doctrine\DBAL\Driver\Exception;
use Doctrine\DBAL\Exception\ConnectionException;
use Doctrine\DBAL\Exception\DriverException;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\DBAL\Exception\InvalidFieldNameException;
use Doctrine\DBAL\Exception\LockWaitTimeoutException;
use Doctrine\DBAL\Exception\NonUniqueFieldNameException;
use Doctrine\DBAL\Exception\NotNullConstraintViolationException;
use Doctrine\DBAL\Exception\ReadOnlyException;
use Doctrine\DBAL\Exception\SyntaxErrorException;
use Doctrine\DBAL\Exception\TableExistsException;
use Doctrine\DBAL\Exception\TableNotFoundException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\DBAL\Query;

<<<<<<< HEAD
use function strpos;
=======
use function str_contains;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

/** @internal */
final class ExceptionConverter implements ExceptionConverterInterface
{
    /** @link http://www.sqlite.org/c3ref/c_abort.html */
    public function convert(Exception $exception, ?Query $query): DriverException
    {
<<<<<<< HEAD
        if (strpos($exception->getMessage(), 'database is locked') !== false) {
=======
        if (str_contains($exception->getMessage(), 'database is locked')) {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            return new LockWaitTimeoutException($exception, $query);
        }

        if (
<<<<<<< HEAD
            strpos($exception->getMessage(), 'must be unique') !== false ||
            strpos($exception->getMessage(), 'is not unique') !== false ||
            strpos($exception->getMessage(), 'are not unique') !== false ||
            strpos($exception->getMessage(), 'UNIQUE constraint failed') !== false
=======
            str_contains($exception->getMessage(), 'must be unique') ||
            str_contains($exception->getMessage(), 'is not unique') ||
            str_contains($exception->getMessage(), 'are not unique') ||
            str_contains($exception->getMessage(), 'UNIQUE constraint failed')
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        ) {
            return new UniqueConstraintViolationException($exception, $query);
        }

        if (
<<<<<<< HEAD
            strpos($exception->getMessage(), 'may not be NULL') !== false ||
            strpos($exception->getMessage(), 'NOT NULL constraint failed') !== false
=======
            str_contains($exception->getMessage(), 'may not be NULL') ||
            str_contains($exception->getMessage(), 'NOT NULL constraint failed')
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        ) {
            return new NotNullConstraintViolationException($exception, $query);
        }

<<<<<<< HEAD
        if (strpos($exception->getMessage(), 'no such table:') !== false) {
            return new TableNotFoundException($exception, $query);
        }

        if (strpos($exception->getMessage(), 'already exists') !== false) {
            return new TableExistsException($exception, $query);
        }

        if (strpos($exception->getMessage(), 'has no column named') !== false) {
            return new InvalidFieldNameException($exception, $query);
        }

        if (strpos($exception->getMessage(), 'ambiguous column name') !== false) {
            return new NonUniqueFieldNameException($exception, $query);
        }

        if (strpos($exception->getMessage(), 'syntax error') !== false) {
            return new SyntaxErrorException($exception, $query);
        }

        if (strpos($exception->getMessage(), 'attempt to write a readonly database') !== false) {
            return new ReadOnlyException($exception, $query);
        }

        if (strpos($exception->getMessage(), 'unable to open database file') !== false) {
            return new ConnectionException($exception, $query);
        }

        if (strpos($exception->getMessage(), 'FOREIGN KEY constraint failed') !== false) {
=======
        if (str_contains($exception->getMessage(), 'no such table:')) {
            return new TableNotFoundException($exception, $query);
        }

        if (str_contains($exception->getMessage(), 'already exists')) {
            return new TableExistsException($exception, $query);
        }

        if (str_contains($exception->getMessage(), 'has no column named')) {
            return new InvalidFieldNameException($exception, $query);
        }

        if (str_contains($exception->getMessage(), 'ambiguous column name')) {
            return new NonUniqueFieldNameException($exception, $query);
        }

        if (str_contains($exception->getMessage(), 'syntax error')) {
            return new SyntaxErrorException($exception, $query);
        }

        if (str_contains($exception->getMessage(), 'attempt to write a readonly database')) {
            return new ReadOnlyException($exception, $query);
        }

        if (str_contains($exception->getMessage(), 'unable to open database file')) {
            return new ConnectionException($exception, $query);
        }

        if (str_contains($exception->getMessage(), 'FOREIGN KEY constraint failed')) {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            return new ForeignKeyConstraintViolationException($exception, $query);
        }

        return new DriverException($exception, $query);
    }
}
