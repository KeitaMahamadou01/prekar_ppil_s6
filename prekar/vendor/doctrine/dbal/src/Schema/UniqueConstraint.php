<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Schema;

use Doctrine\DBAL\Platforms\AbstractPlatform;

use function array_keys;
use function array_map;
use function strtolower;

/**
 * Class for a unique constraint.
 */
<<<<<<< HEAD
class UniqueConstraint extends AbstractAsset implements Constraint
{
    /**
     * Asset identifier instances of the column names the unique constraint is associated with.
     * array($columnName => Identifier)
     *
     * @var Identifier[]
     */
    protected $columns = [];

    /**
     * Platform specific flags.
     * array($flagName => true)
     *
     * @var true[]
     */
    protected $flags = [];

    /**
     * Platform specific options.
     *
     * @var mixed[]
     */
    private array $options;

    /**
     * @param string[] $columns
     * @param string[] $flags
     * @param mixed[]  $options
     */
    public function __construct(string $name, array $columns, array $flags = [], array $options = [])
    {
        $this->_setName($name);

        $this->options = $options;

=======
class UniqueConstraint extends AbstractAsset
{
    /**
     * Asset identifier instances of the column names the unique constraint is associated with.
     *
     * @var array<string, Identifier>
     */
    protected array $columns = [];

    /**
     * Platform specific flags
     *
     * @var array<string, true>
     */
    protected array $flags = [];

    /**
     * @param array<string>        $columns
     * @param array<string>        $flags
     * @param array<string, mixed> $options
     */
    public function __construct(
        string $name,
        array $columns,
        array $flags = [],
        private readonly array $options = [],
    ) {
        $this->_setName($name);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        foreach ($columns as $column) {
            $this->addColumn($column);
        }

        foreach ($flags as $flag) {
            $this->addFlag($flag);
        }
    }

    /**
<<<<<<< HEAD
     * {@inheritDoc}
     */
    public function getColumns()
=======
     * Returns the names of the referencing table columns the constraint is associated with.
     *
     * @return list<string>
     */
    public function getColumns(): array
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return array_keys($this->columns);
    }

    /**
<<<<<<< HEAD
     * {@inheritDoc}
     */
    public function getQuotedColumns(AbstractPlatform $platform)
=======
     * Returns the quoted representation of the column names the constraint is associated with.
     *
     * But only if they were defined with one or a column name
     * is a keyword reserved by the platform.
     * Otherwise, the plain unquoted value as inserted is returned.
     *
     * @param AbstractPlatform $platform The platform to use for quotation.
     *
     * @return list<string>
     */
    public function getQuotedColumns(AbstractPlatform $platform): array
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $columns = [];

        foreach ($this->columns as $column) {
            $columns[] = $column->getQuotedName($platform);
        }

        return $columns;
    }

<<<<<<< HEAD
    /** @return string[] */
    public function getUnquotedColumns(): array
    {
        return array_map([$this, 'trimQuotes'], $this->getColumns());
=======
    /** @return array<int, string> */
    public function getUnquotedColumns(): array
    {
        return array_map($this->trimQuotes(...), $this->getColumns());
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * Returns platform specific flags for unique constraint.
     *
<<<<<<< HEAD
     * @return string[]
=======
     * @return array<int, string>
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
     */
    public function getFlags(): array
    {
        return array_keys($this->flags);
    }

    /**
     * Adds flag for a unique constraint that translates to platform specific handling.
     *
     * @return $this
     *
     * @example $uniqueConstraint->addFlag('CLUSTERED')
     */
<<<<<<< HEAD
    public function addFlag(string $flag): UniqueConstraint
=======
    public function addFlag(string $flag): self
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->flags[strtolower($flag)] = true;

        return $this;
    }

    /**
     * Does this unique constraint have a specific flag?
     */
    public function hasFlag(string $flag): bool
    {
        return isset($this->flags[strtolower($flag)]);
    }

    /**
     * Removes a flag.
     */
    public function removeFlag(string $flag): void
    {
        unset($this->flags[strtolower($flag)]);
    }

<<<<<<< HEAD
    /**
     * Does this unique constraint have a specific option?
     */
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    public function hasOption(string $name): bool
    {
        return isset($this->options[strtolower($name)]);
    }

<<<<<<< HEAD
    /** @return mixed */
    public function getOption(string $name)
=======
    public function getOption(string $name): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->options[strtolower($name)];
    }

<<<<<<< HEAD
    /** @return mixed[] */
=======
    /** @return array<string, mixed> */
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    public function getOptions(): array
    {
        return $this->options;
    }

<<<<<<< HEAD
    /**
     * Adds a new column to the unique constraint.
     */
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    protected function addColumn(string $column): void
    {
        $this->columns[$column] = new Identifier($column);
    }
}
