<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Portability;

use Doctrine\DBAL\Driver\Connection as ConnectionInterface;
use Doctrine\DBAL\Driver\Middleware\AbstractConnectionMiddleware;
<<<<<<< HEAD
use Doctrine\DBAL\Driver\Result as DriverResult;
use Doctrine\DBAL\Driver\Statement as DriverStatement;
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

/**
 * Portability wrapper for a Connection.
 */
final class Connection extends AbstractConnectionMiddleware
{
    public const PORTABILITY_ALL           = 255;
    public const PORTABILITY_NONE          = 0;
    public const PORTABILITY_RTRIM         = 1;
    public const PORTABILITY_EMPTY_TO_NULL = 4;
    public const PORTABILITY_FIX_CASE      = 8;

<<<<<<< HEAD
    private Converter $converter;

    public function __construct(ConnectionInterface $connection, Converter $converter)
    {
        parent::__construct($connection);

        $this->converter = $converter;
    }

    public function prepare(string $sql): DriverStatement
=======
    public function __construct(ConnectionInterface $connection, private readonly Converter $converter)
    {
        parent::__construct($connection);
    }

    public function prepare(string $sql): Statement
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return new Statement(
            parent::prepare($sql),
            $this->converter,
        );
    }

<<<<<<< HEAD
    public function query(string $sql): DriverResult
=======
    public function query(string $sql): Result
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return new Result(
            parent::query($sql),
            $this->converter,
        );
    }
}
