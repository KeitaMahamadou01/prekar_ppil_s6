<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Driver\SQLite3;

use Doctrine\DBAL\Driver\FetchUtils;
use Doctrine\DBAL\Driver\Result as ResultInterface;
<<<<<<< HEAD
=======
use Doctrine\DBAL\Exception\InvalidColumnIndex;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use SQLite3Result;

use const SQLITE3_ASSOC;
use const SQLITE3_NUM;

final class Result implements ResultInterface
{
    private ?SQLite3Result $result;
<<<<<<< HEAD
    private int $changes;

    /** @internal The result can be only instantiated by its driver connection or statement. */
    public function __construct(SQLite3Result $result, int $changes)
    {
        $this->result  = $result;
        $this->changes = $changes;
    }

    /** @inheritDoc */
    public function fetchNumeric()
=======

    /** @internal The result can be only instantiated by its driver connection or statement. */
    public function __construct(SQLite3Result $result, private readonly int $changes)
    {
        $this->result = $result;
    }

    public function fetchNumeric(): array|false
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($this->result === null) {
            return false;
        }

        return $this->result->fetchArray(SQLITE3_NUM);
    }

<<<<<<< HEAD
    /** @inheritDoc */
    public function fetchAssociative()
=======
    public function fetchAssociative(): array|false
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($this->result === null) {
            return false;
        }

        return $this->result->fetchArray(SQLITE3_ASSOC);
    }

<<<<<<< HEAD
    /** @inheritDoc */
    public function fetchOne()
=======
    public function fetchOne(): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return FetchUtils::fetchOne($this);
    }

    /** @inheritDoc */
    public function fetchAllNumeric(): array
    {
        return FetchUtils::fetchAllNumeric($this);
    }

    /** @inheritDoc */
    public function fetchAllAssociative(): array
    {
        return FetchUtils::fetchAllAssociative($this);
    }

    /** @inheritDoc */
    public function fetchFirstColumn(): array
    {
        return FetchUtils::fetchFirstColumn($this);
    }

    public function rowCount(): int
    {
        return $this->changes;
    }

    public function columnCount(): int
    {
        if ($this->result === null) {
            return 0;
        }

        return $this->result->numColumns();
    }

<<<<<<< HEAD
=======
    public function getColumnName(int $index): string
    {
        if ($this->result === null) {
            throw InvalidColumnIndex::new($index);
        }

        $name = $this->result->columnName($index);

        if ($name === false) {
            throw InvalidColumnIndex::new($index);
        }

        return $name;
    }

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    public function free(): void
    {
        if ($this->result === null) {
            return;
        }

        $this->result->finalize();
        $this->result = null;
    }
}
