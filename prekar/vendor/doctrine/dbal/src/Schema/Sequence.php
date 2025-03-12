<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Schema;

use Doctrine\DBAL\Schema\Visitor\Visitor;
use Doctrine\Deprecations\Deprecation;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Schema;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

use function count;
use function sprintf;

/**
 * Sequence structure.
 */
class Sequence extends AbstractAsset
{
<<<<<<< HEAD
    /** @var int */
    protected $allocationSize = 1;

    /** @var int */
    protected $initialValue = 1;

    /** @var int|null */
    protected $cache;

    /**
     * @param string   $name
     * @param int      $allocationSize
     * @param int      $initialValue
     * @param int|null $cache
     */
    public function __construct($name, $allocationSize = 1, $initialValue = 1, $cache = null)
    {
        $this->_setName($name);
        $this->setAllocationSize($allocationSize);
        $this->setInitialValue($initialValue);
        $this->cache = $cache;
    }

    /** @return int */
    public function getAllocationSize()
=======
    protected int $allocationSize = 1;

    protected int $initialValue = 1;

    public function __construct(
        string $name,
        int $allocationSize = 1,
        int $initialValue = 1,
        protected ?int $cache = null,
    ) {
        $this->_setName($name);
        $this->setAllocationSize($allocationSize);
        $this->setInitialValue($initialValue);
    }

    public function getAllocationSize(): int
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->allocationSize;
    }

<<<<<<< HEAD
    /** @return int */
    public function getInitialValue()
=======
    public function getInitialValue(): int
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->initialValue;
    }

<<<<<<< HEAD
    /** @return int|null */
    public function getCache()
=======
    public function getCache(): ?int
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->cache;
    }

<<<<<<< HEAD
    /**
     * @param int $allocationSize
     *
     * @return Sequence
     */
    public function setAllocationSize($allocationSize)
    {
        if ($allocationSize > 0) {
            $this->allocationSize = $allocationSize;
        } else {
            $this->allocationSize = 1;
        }
=======
    public function setAllocationSize(int $allocationSize): self
    {
        $this->allocationSize = $allocationSize;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param int $initialValue
     *
     * @return Sequence
     */
    public function setInitialValue($initialValue)
    {
        if ($initialValue > 0) {
            $this->initialValue = $initialValue;
        } else {
            $this->initialValue = 1;
        }
=======
    public function setInitialValue(int $initialValue): self
    {
        $this->initialValue = $initialValue;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param int $cache
     *
     * @return Sequence
     */
    public function setCache($cache)
=======
    public function setCache(int $cache): self
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->cache = $cache;

        return $this;
    }

    /**
     * Checks if this sequence is an autoincrement sequence for a given table.
     *
     * This is used inside the comparator to not report sequences as missing,
     * when the "from" schema implicitly creates the sequences.
<<<<<<< HEAD
     *
     * @return bool
     */
    public function isAutoIncrementsFor(Table $table)
=======
     */
    public function isAutoIncrementsFor(Table $table): bool
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $primaryKey = $table->getPrimaryKey();

        if ($primaryKey === null) {
            return false;
        }

        $pkColumns = $primaryKey->getColumns();

        if (count($pkColumns) !== 1) {
            return false;
        }

        $column = $table->getColumn($pkColumns[0]);

        if (! $column->getAutoincrement()) {
            return false;
        }

        $sequenceName      = $this->getShortestName($table->getNamespaceName());
        $tableName         = $table->getShortestName($table->getNamespaceName());
        $tableSequenceName = sprintf('%s_%s_seq', $tableName, $column->getShortestName($table->getNamespaceName()));

        return $tableSequenceName === $sequenceName;
    }
<<<<<<< HEAD

    /**
     * @deprecated
     *
     * @return void
     */
    public function visit(Visitor $visitor)
    {
        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/5435',
            'Sequence::visit() is deprecated.',
        );

        $visitor->acceptSequence($this);
    }
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
