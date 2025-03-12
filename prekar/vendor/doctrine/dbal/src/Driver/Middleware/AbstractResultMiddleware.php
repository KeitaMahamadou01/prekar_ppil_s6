<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Driver\Middleware;

use Doctrine\DBAL\Driver\Result;

abstract class AbstractResultMiddleware implements Result
{
    private Result $wrappedResult;

    public function __construct(Result $result)
    {
        $this->wrappedResult = $result;
    }

    /**
     * {@inheritDoc}
     */
    public function fetchNumeric()
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Driver\Middleware;

use Doctrine\DBAL\Driver\Result;
use LogicException;

use function get_debug_type;
use function method_exists;
use function sprintf;

abstract class AbstractResultMiddleware implements Result
{
    public function __construct(private readonly Result $wrappedResult)
    {
    }

    public function fetchNumeric(): array|false
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->wrappedResult->fetchNumeric();
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function fetchAssociative()
=======
    public function fetchAssociative(): array|false
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->wrappedResult->fetchAssociative();
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function fetchOne()
=======
    public function fetchOne(): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->wrappedResult->fetchOne();
    }

    /**
     * {@inheritDoc}
     */
    public function fetchAllNumeric(): array
    {
        return $this->wrappedResult->fetchAllNumeric();
    }

    /**
     * {@inheritDoc}
     */
    public function fetchAllAssociative(): array
    {
        return $this->wrappedResult->fetchAllAssociative();
    }

    /**
     * {@inheritDoc}
     */
    public function fetchFirstColumn(): array
    {
        return $this->wrappedResult->fetchFirstColumn();
    }

<<<<<<< HEAD
    public function rowCount(): int
=======
    public function rowCount(): int|string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->wrappedResult->rowCount();
    }

    public function columnCount(): int
    {
        return $this->wrappedResult->columnCount();
    }

<<<<<<< HEAD
=======
    public function getColumnName(int $index): string
    {
        if (! method_exists($this->wrappedResult, 'getColumnName')) {
            throw new LogicException(sprintf(
                'The driver result %s does not support accessing the column name.',
                get_debug_type($this->wrappedResult),
            ));
        }

        return $this->wrappedResult->getColumnName($index);
    }

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    public function free(): void
    {
        $this->wrappedResult->free();
    }
}
