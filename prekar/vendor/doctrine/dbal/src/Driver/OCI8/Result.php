<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Driver\OCI8;

use Doctrine\DBAL\Driver\Exception;
use Doctrine\DBAL\Driver\FetchUtils;
use Doctrine\DBAL\Driver\OCI8\Exception\Error;
use Doctrine\DBAL\Driver\Result as ResultInterface;
<<<<<<< HEAD
=======
use Doctrine\DBAL\Exception\InvalidColumnIndex;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

use function oci_cancel;
use function oci_error;
use function oci_fetch_all;
use function oci_fetch_array;
<<<<<<< HEAD
=======
use function oci_field_name;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use function oci_num_fields;
use function oci_num_rows;

use const OCI_ASSOC;
use const OCI_FETCHSTATEMENT_BY_COLUMN;
use const OCI_FETCHSTATEMENT_BY_ROW;
use const OCI_NUM;
use const OCI_RETURN_LOBS;
use const OCI_RETURN_NULLS;

final class Result implements ResultInterface
{
<<<<<<< HEAD
    /** @var resource */
    private $statement;

=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    /**
     * @internal The result can be only instantiated by its driver connection or statement.
     *
     * @param resource $statement
     */
<<<<<<< HEAD
    public function __construct($statement)
    {
        $this->statement = $statement;
    }

    /**
     * {@inheritDoc}
     */
    public function fetchNumeric()
=======
    public function __construct(private readonly mixed $statement)
    {
    }

    public function fetchNumeric(): array|false
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->fetch(OCI_NUM);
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
        return $this->fetch(OCI_ASSOC);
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
        return FetchUtils::fetchOne($this);
    }

    /**
     * {@inheritDoc}
     */
    public function fetchAllNumeric(): array
    {
        return $this->fetchAll(OCI_NUM, OCI_FETCHSTATEMENT_BY_ROW);
    }

    /**
     * {@inheritDoc}
     */
    public function fetchAllAssociative(): array
    {
        return $this->fetchAll(OCI_ASSOC, OCI_FETCHSTATEMENT_BY_ROW);
    }

    /**
     * {@inheritDoc}
     */
    public function fetchFirstColumn(): array
    {
        return $this->fetchAll(OCI_NUM, OCI_FETCHSTATEMENT_BY_COLUMN)[0];
    }

    public function rowCount(): int
    {
        $count = oci_num_rows($this->statement);

        if ($count !== false) {
            return $count;
        }

        return 0;
    }

    public function columnCount(): int
    {
        $count = oci_num_fields($this->statement);

        if ($count !== false) {
            return $count;
        }

        return 0;
    }

<<<<<<< HEAD
=======
    public function getColumnName(int $index): string
    {
        // OCI expects a 1-based index while DBAL works with a O-based index.
        $name = @oci_field_name($this->statement, $index + 1);

        if ($name === false) {
            throw InvalidColumnIndex::new($index);
        }

        return $name;
    }

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    public function free(): void
    {
        oci_cancel($this->statement);
    }

<<<<<<< HEAD
    /**
     * @return mixed|false
     *
     * @throws Exception
     */
    private function fetch(int $mode)
=======
    /** @throws Exception */
    private function fetch(int $mode): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $result = oci_fetch_array($this->statement, $mode | OCI_RETURN_NULLS | OCI_RETURN_LOBS);

        if ($result === false && oci_error($this->statement) !== false) {
            throw Error::new($this->statement);
        }

        return $result;
    }

    /** @return array<mixed> */
    private function fetchAll(int $mode, int $fetchStructure): array
    {
        oci_fetch_all(
            $this->statement,
            $result,
            0,
            -1,
            $mode | OCI_RETURN_NULLS | $fetchStructure | OCI_RETURN_LOBS,
        );

        return $result;
    }
}
