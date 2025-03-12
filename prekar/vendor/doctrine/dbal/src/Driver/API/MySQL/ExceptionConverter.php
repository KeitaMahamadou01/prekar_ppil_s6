<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Driver\API\MySQL;

use Doctrine\DBAL\Driver\API\ExceptionConverter as ExceptionConverterInterface;
use Doctrine\DBAL\Driver\Exception;
use Doctrine\DBAL\Exception\ConnectionException;
use Doctrine\DBAL\Exception\ConnectionLost;
use Doctrine\DBAL\Exception\DatabaseDoesNotExist;
use Doctrine\DBAL\Exception\DeadlockException;
use Doctrine\DBAL\Exception\DriverException;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\DBAL\Exception\InvalidFieldNameException;
use Doctrine\DBAL\Exception\LockWaitTimeoutException;
use Doctrine\DBAL\Exception\NonUniqueFieldNameException;
use Doctrine\DBAL\Exception\NotNullConstraintViolationException;
use Doctrine\DBAL\Exception\SyntaxErrorException;
use Doctrine\DBAL\Exception\TableExistsException;
use Doctrine\DBAL\Exception\TableNotFoundException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\DBAL\Query;

/** @internal */
final class ExceptionConverter implements ExceptionConverterInterface
{
    /**
     * @link https://dev.mysql.com/doc/mysql-errors/8.0/en/client-error-reference.html
     * @link https://dev.mysql.com/doc/mysql-errors/8.0/en/server-error-reference.html
     */
    public function convert(Exception $exception, ?Query $query): DriverException
    {
<<<<<<< HEAD
        switch ($exception->getCode()) {
            case 1008:
                return new DatabaseDoesNotExist($exception, $query);

            case 1213:
                return new DeadlockException($exception, $query);

            case 1205:
                return new LockWaitTimeoutException($exception, $query);

            case 1050:
                return new TableExistsException($exception, $query);

            case 1051:
            case 1146:
                return new TableNotFoundException($exception, $query);

            case 1216:
            case 1217:
            case 1451:
            case 1452:
            case 1701:
                return new ForeignKeyConstraintViolationException($exception, $query);

            case 1062:
            case 1557:
            case 1569:
            case 1586:
                return new UniqueConstraintViolationException($exception, $query);

            case 1054:
            case 1166:
            case 1611:
                return new InvalidFieldNameException($exception, $query);

            case 1052:
            case 1060:
            case 1110:
                return new NonUniqueFieldNameException($exception, $query);

            case 1064:
            case 1149:
            case 1287:
            case 1341:
            case 1342:
            case 1343:
            case 1344:
            case 1382:
            case 1479:
            case 1541:
            case 1554:
            case 1626:
                return new SyntaxErrorException($exception, $query);

            case 1044:
            case 1045:
            case 1046:
            case 1049:
            case 1095:
            case 1142:
            case 1143:
            case 1227:
            case 1370:
            case 1429:
            case 2002:
            case 2005:
            case 2054:
                return new ConnectionException($exception, $query);

            case 2006:
            case 4031:
                return new ConnectionLost($exception, $query);

            case 1048:
            case 1121:
            case 1138:
            case 1171:
            case 1252:
            case 1263:
            case 1364:
            case 1566:
                return new NotNullConstraintViolationException($exception, $query);
        }

        return new DriverException($exception, $query);
=======
        return match ($exception->getCode()) {
            1008 => new DatabaseDoesNotExist($exception, $query),
            1213 => new DeadlockException($exception, $query),
            1205 => new LockWaitTimeoutException($exception, $query),
            1050 => new TableExistsException($exception, $query),
            1051,
            1146 => new TableNotFoundException($exception, $query),
            1216,
            1217,
            1451,
            1452,
            1701 => new ForeignKeyConstraintViolationException($exception, $query),
            1062,
            1557,
            1569,
            1586 => new UniqueConstraintViolationException($exception, $query),
            1054,
            1166,
            1611 => new InvalidFieldNameException($exception, $query),
            1052,
            1060,
            1110 => new NonUniqueFieldNameException($exception, $query),
            1064,
            1149,
            1287,
            1341,
            1342,
            1343,
            1344,
            1382,
            1479,
            1541,
            1554,
            1626 => new SyntaxErrorException($exception, $query),
            1044,
            1045,
            1046,
            1049,
            1095,
            1142,
            1143,
            1227,
            1370,
            1429,
            2002,
            2005,
            2054 => new ConnectionException($exception, $query),
            2006,
            4031 => new ConnectionLost($exception, $query),
            1048,
            1121,
            1138,
            1171,
            1252,
            1263,
            1364,
            1566 => new NotNullConstraintViolationException($exception, $query),
            default => new DriverException($exception, $query),
        };
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
