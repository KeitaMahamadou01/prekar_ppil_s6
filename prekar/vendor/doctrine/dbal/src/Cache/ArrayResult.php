<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Cache;

use Doctrine\DBAL\Driver\FetchUtils;
use Doctrine\DBAL\Driver\Result;
<<<<<<< HEAD

use function array_values;
use function count;
use function reset;
=======
use Doctrine\DBAL\Exception\InvalidColumnIndex;

use function array_combine;
use function array_keys;
use function array_map;
use function array_values;
use function count;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

/** @internal The class is internal to the caching layer implementation. */
final class ArrayResult implements Result
{
<<<<<<< HEAD
    /** @var list<array<string, mixed>> */
    private array $data;

    private int $columnCount = 0;
    private int $num         = 0;

    /** @param list<array<string, mixed>> $data */
    public function __construct(array $data)
    {
        $this->data = $data;
        if (count($data) === 0) {
            return;
        }

        $this->columnCount = count($data[0]);
    }

    /**
     * {@inheritDoc}
     */
    public function fetchNumeric()
    {
        $row = $this->fetch();

        if ($row === false) {
            return false;
        }

        return array_values($row);
    }

    /**
     * {@inheritDoc}
     */
    public function fetchAssociative()
=======
    private int $num = 0;

    /**
     * @param list<string>      $columnNames The names of the result columns. Must be non-empty.
     * @param list<list<mixed>> $rows        The rows of the result. Each row must have the same number of columns
     *                                       as the number of column names.
     */
    public function __construct(
        private readonly array $columnNames,
        private array $rows,
    ) {
    }

    public function fetchNumeric(): array|false
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->fetch();
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function fetchOne()
=======
    public function fetchAssociative(): array|false
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $row = $this->fetch();

        if ($row === false) {
            return false;
        }

<<<<<<< HEAD
        return reset($row);
=======
        return array_combine($this->columnNames, $row);
    }

    public function fetchOne(): mixed
    {
        $row = $this->fetch();

        if ($row === false) {
            return false;
        }

        return $row[0];
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * {@inheritDoc}
     */
    public function fetchAllNumeric(): array
    {
        return FetchUtils::fetchAllNumeric($this);
    }

    /**
     * {@inheritDoc}
     */
    public function fetchAllAssociative(): array
    {
        return FetchUtils::fetchAllAssociative($this);
    }

    /**
     * {@inheritDoc}
     */
    public function fetchFirstColumn(): array
    {
        return FetchUtils::fetchFirstColumn($this);
    }

    public function rowCount(): int
    {
<<<<<<< HEAD
        return count($this->data);
=======
        return count($this->rows);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function columnCount(): int
    {
<<<<<<< HEAD
        return $this->columnCount;
=======
        return count($this->columnNames);
    }

    public function getColumnName(int $index): string
    {
        return $this->columnNames[$index] ?? throw InvalidColumnIndex::new($index);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function free(): void
    {
<<<<<<< HEAD
        $this->data = [];
    }

    /** @return array<string, mixed>|false */
    private function fetch()
    {
        if (! isset($this->data[$this->num])) {
            return false;
        }

        return $this->data[$this->num++];
=======
        $this->rows = [];
    }

    /** @return array{list<string>, list<list<mixed>>} */
    public function __serialize(): array
    {
        return [$this->columnNames, $this->rows];
    }

    /** @param mixed[] $data */
    public function __unserialize(array $data): void
    {
        // Handle objects serialized with DBAL 4.1 and earlier.
        if (isset($data["\0" . self::class . "\0data"])) {
            /** @var list<array<string, mixed>> $legacyData */
            $legacyData = $data["\0" . self::class . "\0data"];

            $this->columnNames = array_keys($legacyData[0] ?? []);
            $this->rows        = array_map(array_values(...), $legacyData);

            return;
        }

        [$this->columnNames, $this->rows] = $data;
    }

    /** @return list<mixed>|false */
    private function fetch(): array|false
    {
        if (! isset($this->rows[$this->num])) {
            return false;
        }

        return $this->rows[$this->num++];
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
