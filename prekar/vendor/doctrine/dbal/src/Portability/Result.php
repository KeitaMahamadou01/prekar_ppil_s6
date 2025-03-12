<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Portability;

use Doctrine\DBAL\Driver\Middleware\AbstractResultMiddleware;
use Doctrine\DBAL\Driver\Result as ResultInterface;

final class Result extends AbstractResultMiddleware
{
<<<<<<< HEAD
    private Converter $converter;

    /** @internal The result can be only instantiated by the portability connection or statement. */
    public function __construct(ResultInterface $result, Converter $converter)
    {
        parent::__construct($result);

        $this->converter = $converter;
    }

    /**
     * {@inheritDoc}
     */
    public function fetchNumeric()
=======
    /** @internal The result can be only instantiated by the portability connection or statement. */
    public function __construct(ResultInterface $result, private readonly Converter $converter)
    {
        parent::__construct($result);
    }

    public function fetchNumeric(): array|false
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->converter->convertNumeric(
            parent::fetchNumeric(),
        );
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
        return $this->converter->convertAssociative(
            parent::fetchAssociative(),
        );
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
        return $this->converter->convertOne(
            parent::fetchOne(),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function fetchAllNumeric(): array
    {
        return $this->converter->convertAllNumeric(
            parent::fetchAllNumeric(),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function fetchAllAssociative(): array
    {
        return $this->converter->convertAllAssociative(
            parent::fetchAllAssociative(),
        );
    }

    /**
     * {@inheritDoc}
     */
    public function fetchFirstColumn(): array
    {
        return $this->converter->convertFirstColumn(
            parent::fetchFirstColumn(),
        );
    }
<<<<<<< HEAD
=======

    public function getColumnName(int $index): string
    {
        return $this->converter->convertColumnName(
            parent::getColumnName($index),
        );
    }
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
