<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Driver\Mysqli;

use Doctrine\DBAL\Driver\Exception;
use Doctrine\DBAL\Driver\FetchUtils;
use Doctrine\DBAL\Driver\Mysqli\Exception\StatementError;
use Doctrine\DBAL\Driver\Result as ResultInterface;
<<<<<<< HEAD
=======
use Doctrine\DBAL\Exception\InvalidColumnIndex;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use mysqli_sql_exception;
use mysqli_stmt;

use function array_column;
use function array_combine;
use function array_fill;
use function count;

final class Result implements ResultInterface
{
<<<<<<< HEAD
    private mysqli_stmt $statement;

    /**
     * Maintains a reference to the Statement that generated this result. This ensures that the lifetime of the
     * Statement is managed in conjunction with its associated results, so they are destroyed together
     * at the appropriate time {@see Statement::__destruct()}.
     *
     * @phpstan-ignore property.onlyWritten
     */
    private ?Statement $statementReference = null;

=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    /**
     * Whether the statement result has columns. The property should be used only after the result metadata
     * has been fetched ({@see $metadataFetched}). Otherwise, the property value is undetermined.
     */
<<<<<<< HEAD
    private bool $hasColumns = false;
=======
    private readonly bool $hasColumns;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Mapping of statement result column indexes to their names. The property should be used only
     * if the statement result has columns ({@see $hasColumns}). Otherwise, the property value is undetermined.
     *
     * @var array<int,string>
     */
<<<<<<< HEAD
    private array $columnNames = [];
=======
    private readonly array $columnNames;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /** @var mixed[] */
    private array $boundValues = [];

    /**
     * @internal The result can be only instantiated by its driver connection or statement.
     *
<<<<<<< HEAD
     * @throws Exception
     */
    public function __construct(
        mysqli_stmt $statement,
        ?Statement $statementReference = null
    ) {
        $this->statement          = $statement;
        $this->statementReference = $statementReference;

        $meta = $statement->result_metadata();
=======
     * @param Statement|null $statementReference Maintains a reference to the Statement that generated this result. This
     *                                           ensures that the lifetime of the Statement is managed in conjunction
     *                                           with its associated results, so they are destroyed together at the
     *                                           appropriate time, see {@see Statement::__destruct()}.
     *
     * @throws Exception
     */
    public function __construct(
        private readonly mysqli_stmt $statement,
        private ?Statement $statementReference = null, // @phpstan-ignore property.onlyWritten
    ) {
        $meta              = $statement->result_metadata();
        $this->hasColumns  = $meta !== false;
        $this->columnNames = $meta !== false ? array_column($meta->fetch_fields(), 'name') : [];
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        if ($meta === false) {
            return;
        }

<<<<<<< HEAD
        $this->hasColumns = true;

        $this->columnNames = array_column($meta->fetch_fields(), 'name');

=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        $meta->free();

        // Store result of every execution which has it. Otherwise it will be impossible
        // to execute a new statement in case if the previous one has non-fetched rows
        // @link http://dev.mysql.com/doc/refman/5.7/en/commands-out-of-sync.html
        $this->statement->store_result();

        // Bind row values _after_ storing the result. Otherwise, if mysqli is compiled with libmysql,
        // it will have to allocate as much memory as it may be needed for the given column type
        // (e.g. for a LONGBLOB column it's 4 gigabytes)
        // @link https://bugs.php.net/bug.php?id=51386#1270673122
        //
        // Make sure that the values are bound after each execution. Otherwise, if free() has been
        // previously called on the result, the values are unbound making the statement unusable.
        //
        // It's also important that row values are bound after _each_ call to store_result(). Otherwise,
        // if mysqli is compiled with libmysql, subsequently fetched string values will get truncated
        // to the length of the ones fetched during the previous execution.
        $this->boundValues = array_fill(0, count($this->columnNames), null);

        // The following is necessary as PHP cannot handle references to properties properly
        $refs = &$this->boundValues;

        if (! $this->statement->bind_result(...$refs)) {
            throw StatementError::new($this->statement);
        }
    }

<<<<<<< HEAD
    /**
     * {@inheritDoc}
     */
    public function fetchNumeric()
=======
    public function fetchNumeric(): array|false
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        try {
            $ret = $this->statement->fetch();
        } catch (mysqli_sql_exception $e) {
            throw StatementError::upcast($e);
        }

        if ($ret === false) {
            throw StatementError::new($this->statement);
        }

        if ($ret === null) {
            return false;
        }

        $values = [];

        foreach ($this->boundValues as $v) {
            $values[] = $v;
        }

        return $values;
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
        $values = $this->fetchNumeric();

        if ($values === false) {
            return false;
        }

        return array_combine($this->columnNames, $values);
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

<<<<<<< HEAD
    public function rowCount(): int
=======
    public function rowCount(): int|string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($this->hasColumns) {
            return $this->statement->num_rows;
        }

        return $this->statement->affected_rows;
    }

    public function columnCount(): int
    {
        return $this->statement->field_count;
    }

<<<<<<< HEAD
=======
    public function getColumnName(int $index): string
    {
        return $this->columnNames[$index] ?? throw InvalidColumnIndex::new($index);
    }

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    public function free(): void
    {
        $this->statement->free_result();
    }
}
