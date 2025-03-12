<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Schema;

use Doctrine\Deprecations\Deprecation;

use function in_array;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Schema;

use function strcasecmp;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

/**
 * Represents the change of a column.
 */
class ColumnDiff
{
<<<<<<< HEAD
    /**
     * @deprecated Use {@see $fromColumn} and {@see Column::getName()} instead.
     *
     * @var string
     */
    public $oldColumnName;

    /**
     * @internal Use {@see getNewColumn()} instead.
     *
     * @var Column
     */
    public $column;

    /**
     * @deprecated Use {@see hasTypeChanged()}, {@see hasLengthChanged()}, {@see hasPrecisionChanged()},
     * {@see hasScaleChanged()}, {@see hasUnsignedChanged()}, {@see hasFixedChanged()}, {@see hasNotNullChanged()},
     * {@see hasDefaultChanged()}, {@see hasAutoIncrementChanged()} or {@see hasCommentChanged()} instead.
     *
     * @var string[]
     */
    public $changedProperties = [];

    /**
     * @internal Use {@see getOldColumn()} instead.
     *
     * @var Column|null
     */
    public $fromColumn;

    /**
     * @internal The diff can be only instantiated by a {@see Comparator}.
     *
     * @param string   $oldColumnName
     * @param string[] $changedProperties
     */
    public function __construct(
        $oldColumnName,
        Column $column,
        array $changedProperties = [],
        ?Column $fromColumn = null
    ) {
        if ($fromColumn === null) {
            Deprecation::triggerIfCalledFromOutside(
                'doctrine/dbal',
                'https://github.com/doctrine/dbal/pull/4785',
                'Not passing the $fromColumn to %s is deprecated.',
                __METHOD__,
            );
        }

        $this->oldColumnName     = $oldColumnName;
        $this->column            = $column;
        $this->changedProperties = $changedProperties;
        $this->fromColumn        = $fromColumn;
    }

    public function getOldColumn(): ?Column
    {
        return $this->fromColumn;
=======
    /** @internal The diff can be only instantiated by a {@see Comparator}. */
    public function __construct(private readonly Column $oldColumn, private readonly Column $newColumn)
    {
    }

    public function countChangedProperties(): int
    {
        return (int) $this->hasUnsignedChanged()
            + (int) $this->hasAutoIncrementChanged()
            + (int) $this->hasDefaultChanged()
            + (int) $this->hasFixedChanged()
            + (int) $this->hasPrecisionChanged()
            + (int) $this->hasScaleChanged()
            + (int) $this->hasLengthChanged()
            + (int) $this->hasNotNullChanged()
            + (int) $this->hasNameChanged()
            + (int) $this->hasTypeChanged()
            + (int) $this->hasPlatformOptionsChanged()
            + (int) $this->hasCommentChanged();
    }

    public function getOldColumn(): Column
    {
        return $this->oldColumn;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function getNewColumn(): Column
    {
<<<<<<< HEAD
        return $this->column;
=======
        return $this->newColumn;
    }

    public function hasNameChanged(): bool
    {
        $oldColumn = $this->getOldColumn();

        // Column names are case insensitive
        return strcasecmp($oldColumn->getName(), $this->getNewColumn()->getName()) !== 0;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function hasTypeChanged(): bool
    {
<<<<<<< HEAD
        return $this->hasChanged('type');
=======
        return $this->newColumn->getType()::class !== $this->oldColumn->getType()::class;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function hasLengthChanged(): bool
    {
<<<<<<< HEAD
        return $this->hasChanged('length');
=======
        return $this->hasPropertyChanged(static function (Column $column): ?int {
            return $column->getLength();
        });
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function hasPrecisionChanged(): bool
    {
<<<<<<< HEAD
        return $this->hasChanged('precision');
=======
        return $this->hasPropertyChanged(static function (Column $column): ?int {
            return $column->getPrecision();
        });
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function hasScaleChanged(): bool
    {
<<<<<<< HEAD
        return $this->hasChanged('scale');
=======
        return $this->hasPropertyChanged(static function (Column $column): int {
            return $column->getScale();
        });
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function hasUnsignedChanged(): bool
    {
<<<<<<< HEAD
        return $this->hasChanged('unsigned');
=======
        return $this->hasPropertyChanged(static function (Column $column): bool {
            return $column->getUnsigned();
        });
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function hasFixedChanged(): bool
    {
<<<<<<< HEAD
        return $this->hasChanged('fixed');
=======
        return $this->hasPropertyChanged(static function (Column $column): bool {
            return $column->getFixed();
        });
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function hasNotNullChanged(): bool
    {
<<<<<<< HEAD
        return $this->hasChanged('notnull');
=======
        return $this->hasPropertyChanged(static function (Column $column): bool {
            return $column->getNotnull();
        });
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function hasDefaultChanged(): bool
    {
<<<<<<< HEAD
        return $this->hasChanged('default');
=======
        $oldDefault = $this->oldColumn->getDefault();
        $newDefault = $this->newColumn->getDefault();

        // Null values need to be checked additionally as they tell whether to create or drop a default value.
        // null != 0, null != false, null != '' etc. This affects platform's table alteration SQL generation.
        if (($newDefault === null) xor ($oldDefault === null)) {
            return true;
        }

        return $newDefault != $oldDefault;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function hasAutoIncrementChanged(): bool
    {
<<<<<<< HEAD
        return $this->hasChanged('autoincrement');
=======
        return $this->hasPropertyChanged(static function (Column $column): bool {
            return $column->getAutoincrement();
        });
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function hasCommentChanged(): bool
    {
<<<<<<< HEAD
        return $this->hasChanged('comment');
    }

    /**
     * @deprecated Use {@see hasTypeChanged()}, {@see hasLengthChanged()}, {@see hasPrecisionChanged()},
     * {@see hasScaleChanged()}, {@see hasUnsignedChanged()}, {@see hasFixedChanged()}, {@see hasNotNullChanged()},
     * {@see hasDefaultChanged()}, {@see hasAutoIncrementChanged()} or {@see hasCommentChanged()} instead.
     *
     * @param string $propertyName
     *
     * @return bool
     */
    public function hasChanged($propertyName)
    {
        return in_array($propertyName, $this->changedProperties, true);
    }

    /**
     * @deprecated Use {@see $fromColumn} instead.
     *
     * @return Identifier
     */
    public function getOldColumnName()
    {
        Deprecation::trigger(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/5622',
            '%s is deprecated. Use $fromColumn instead.',
            __METHOD__,
        );

        if ($this->fromColumn !== null) {
            $name  = $this->fromColumn->getName();
            $quote = $this->fromColumn->isQuoted();
        } else {
            $name  = $this->oldColumnName;
            $quote = false;
        }

        return new Identifier($name, $quote);
=======
        return $this->hasPropertyChanged(static function (Column $column): string {
            return $column->getComment();
        });
    }

    public function hasPlatformOptionsChanged(): bool
    {
        return $this->hasPropertyChanged(static function (Column $column): array {
            return $column->getPlatformOptions();
        });
    }

    private function hasPropertyChanged(callable $property): bool
    {
        return $property($this->newColumn) !== $property($this->oldColumn);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
