<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Schema;

use Doctrine\Deprecations\Deprecation;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Schema;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

/**
 * Configuration for a Schema.
 */
class SchemaConfig
{
<<<<<<< HEAD
    /**
     * @deprecated
     *
     * @var bool
     */
    protected $hasExplicitForeignKeyIndexes = false;

    /** @var int */
    protected $maxIdentifierLength = 63;

    /** @var string|null */
    protected $name;

    /** @var mixed[] */
    protected $defaultTableOptions = [];

    /**
     * @deprecated
     *
     * @return bool
     */
    public function hasExplicitForeignKeyIndexes()
    {
        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/4822',
            'SchemaConfig::hasExplicitForeignKeyIndexes() is deprecated.',
        );

        return $this->hasExplicitForeignKeyIndexes;
    }

    /**
     * @deprecated
     *
     * @param bool $flag
     *
     * @return void
     */
    public function setExplicitForeignKeyIndexes($flag)
    {
        Deprecation::trigger(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/4822',
            'SchemaConfig::setExplicitForeignKeyIndexes() is deprecated.',
        );

        $this->hasExplicitForeignKeyIndexes = (bool) $flag;
    }

    /**
     * @param int $length
     *
     * @return void
     */
    public function setMaxIdentifierLength($length)
    {
        $this->maxIdentifierLength = (int) $length;
    }

    /** @return int */
    public function getMaxIdentifierLength()
=======
    protected int $maxIdentifierLength = 63;

    protected ?string $name = null;

    /** @var array<string, mixed> */
    protected array $defaultTableOptions = [];

    public function setMaxIdentifierLength(int $length): void
    {
        $this->maxIdentifierLength = $length;
    }

    public function getMaxIdentifierLength(): int
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->maxIdentifierLength;
    }

    /**
     * Gets the default namespace of schema objects.
<<<<<<< HEAD
     *
     * @return string|null
     */
    public function getName()
=======
     */
    public function getName(): ?string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->name;
    }

    /**
     * Sets the default namespace name of schema objects.
<<<<<<< HEAD
     *
     * @param string $name The value to set.
     *
     * @return void
     */
    public function setName($name)
=======
     */
    public function setName(?string $name): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->name = $name;
    }

    /**
     * Gets the default options that are passed to Table instances created with
     * Schema#createTable().
     *
<<<<<<< HEAD
     * @return mixed[]
     */
    public function getDefaultTableOptions()
=======
     * @return array<string, mixed>
     */
    public function getDefaultTableOptions(): array
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->defaultTableOptions;
    }

<<<<<<< HEAD
    /**
     * @param mixed[] $defaultTableOptions
     *
     * @return void
     */
    public function setDefaultTableOptions(array $defaultTableOptions)
=======
    /** @param array<string, mixed> $defaultTableOptions */
    public function setDefaultTableOptions(array $defaultTableOptions): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->defaultTableOptions = $defaultTableOptions;
    }
}
