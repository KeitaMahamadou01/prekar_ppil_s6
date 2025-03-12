<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Schema;

use Doctrine\DBAL\Schema\Exception\UnknownColumnOption;
use Doctrine\DBAL\Types\Type;
<<<<<<< HEAD
use Doctrine\Deprecations\Deprecation;

use function array_merge;
use function is_numeric;
=======

use function array_merge;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use function method_exists;

/**
 * Object representation of a database column.
 */
class Column extends AbstractAsset
{
<<<<<<< HEAD
    /** @var Type */
    protected $_type;

    /** @var int|null */
    protected $_length;

    /** @var int */
    protected $_precision = 10;

    /** @var int */
    protected $_scale = 0;

    /** @var bool */
    protected $_unsigned = false;

    /** @var bool */
    protected $_fixed = false;

    /** @var bool */
    protected $_notnull = true;

    /** @var mixed */
    protected $_default;

    /** @var bool */
    protected $_autoincrement = false;

    /** @var mixed[] */
    protected $_platformOptions = [];

    /** @var string|null */
    protected $_columnDefinition;

    /** @var string|null */
    protected $_comment;

    /**
     * @deprecated Use {@link $_platformOptions} instead
     *
     * @var mixed[]
     */
    protected $_customSchemaOptions = [];
=======
    protected Type $_type;

    protected ?int $_length = null;

    protected ?int $_precision = null;

    protected int $_scale = 0;

    protected bool $_unsigned = false;

    protected bool $_fixed = false;

    protected bool $_notnull = true;

    protected mixed $_default = null;

    protected bool $_autoincrement = false;

    /** @var list<string> */
    protected array $_values = [];

    /** @var array<string, mixed> */
    protected array $_platformOptions = [];

    protected ?string $_columnDefinition = null;

    protected string $_comment = '';
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Creates a new Column.
     *
<<<<<<< HEAD
     * @param string  $name
     * @param mixed[] $options
     *
     * @throws SchemaException
     */
    public function __construct($name, Type $type, array $options = [])
=======
     * @param array<string, mixed> $options
     */
    public function __construct(string $name, Type $type, array $options = [])
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->_setName($name);
        $this->setType($type);
        $this->setOptions($options);
    }

<<<<<<< HEAD
    /**
     * @param mixed[] $options
     *
     * @return Column
     *
     * @throws SchemaException
     */
    public function setOptions(array $options)
=======
    /** @param array<string, mixed> $options */
    public function setOptions(array $options): self
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        foreach ($options as $name => $value) {
            $method = 'set' . $name;

            if (! method_exists($this, $method)) {
                throw UnknownColumnOption::new($name);
            }

            $this->$method($value);
        }

        return $this;
    }

<<<<<<< HEAD
    /** @return Column */
    public function setType(Type $type)
=======
    public function setType(Type $type): self
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->_type = $type;

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param int|null $length
     *
     * @return Column
     */
    public function setLength($length)
    {
        if ($length !== null) {
            $this->_length = (int) $length;
        } else {
            $this->_length = null;
        }
=======
    public function setLength(?int $length): self
    {
        $this->_length = $length;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param int $precision
     *
     * @return Column
     */
    public function setPrecision($precision)
    {
        if (! is_numeric($precision)) {
            $precision = 10; // defaults to 10 when no valid precision is given.
        }

        $this->_precision = (int) $precision;
=======
    public function setPrecision(?int $precision): self
    {
        $this->_precision = $precision;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param int $scale
     *
     * @return Column
     */
    public function setScale($scale)
    {
        if (! is_numeric($scale)) {
            $scale = 0;
        }

        $this->_scale = (int) $scale;
=======
    public function setScale(int $scale): self
    {
        $this->_scale = $scale;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param bool $unsigned
     *
     * @return Column
     */
    public function setUnsigned($unsigned)
    {
        $this->_unsigned = (bool) $unsigned;
=======
    public function setUnsigned(bool $unsigned): self
    {
        $this->_unsigned = $unsigned;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param bool $fixed
     *
     * @return Column
     */
    public function setFixed($fixed)
    {
        $this->_fixed = (bool) $fixed;
=======
    public function setFixed(bool $fixed): self
    {
        $this->_fixed = $fixed;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param bool $notnull
     *
     * @return Column
     */
    public function setNotnull($notnull)
    {
        $this->_notnull = (bool) $notnull;
=======
    public function setNotnull(bool $notnull): self
    {
        $this->_notnull = $notnull;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param mixed $default
     *
     * @return Column
     */
    public function setDefault($default)
=======
    public function setDefault(mixed $default): self
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->_default = $default;

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param mixed[] $platformOptions
     *
     * @return Column
     */
    public function setPlatformOptions(array $platformOptions)
=======
    /** @param array<string, mixed> $platformOptions */
    public function setPlatformOptions(array $platformOptions): self
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->_platformOptions = $platformOptions;

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param string $name
     * @param mixed  $value
     *
     * @return Column
     */
    public function setPlatformOption($name, $value)
=======
    public function setPlatformOption(string $name, mixed $value): self
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->_platformOptions[$name] = $value;

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param string|null $value
     *
     * @return Column
     */
    public function setColumnDefinition($value)
=======
    public function setColumnDefinition(?string $value): self
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->_columnDefinition = $value;

        return $this;
    }

<<<<<<< HEAD
    /** @return Type */
    public function getType()
=======
    public function getType(): Type
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_type;
    }

<<<<<<< HEAD
    /** @return int|null */
    public function getLength()
=======
    public function getLength(): ?int
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_length;
    }

<<<<<<< HEAD
    /** @return int */
    public function getPrecision()
=======
    public function getPrecision(): ?int
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_precision;
    }

<<<<<<< HEAD
    /** @return int */
    public function getScale()
=======
    public function getScale(): int
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_scale;
    }

<<<<<<< HEAD
    /** @return bool */
    public function getUnsigned()
=======
    public function getUnsigned(): bool
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_unsigned;
    }

<<<<<<< HEAD
    /** @return bool */
    public function getFixed()
=======
    public function getFixed(): bool
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_fixed;
    }

<<<<<<< HEAD
    /** @return bool */
    public function getNotnull()
=======
    public function getNotnull(): bool
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_notnull;
    }

<<<<<<< HEAD
    /** @return mixed */
    public function getDefault()
=======
    public function getDefault(): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_default;
    }

<<<<<<< HEAD
    /** @return mixed[] */
    public function getPlatformOptions()
=======
    /** @return array<string, mixed> */
    public function getPlatformOptions(): array
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_platformOptions;
    }

<<<<<<< HEAD
    /**
     * @param string $name
     *
     * @return bool
     */
    public function hasPlatformOption($name)
=======
    public function hasPlatformOption(string $name): bool
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return isset($this->_platformOptions[$name]);
    }

<<<<<<< HEAD
    /**
     * @param string $name
     *
     * @return mixed
     */
    public function getPlatformOption($name)
=======
    public function getPlatformOption(string $name): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_platformOptions[$name];
    }

<<<<<<< HEAD
    /** @return string|null */
    public function getColumnDefinition()
=======
    public function getColumnDefinition(): ?string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_columnDefinition;
    }

<<<<<<< HEAD
    /** @return bool */
    public function getAutoincrement()
=======
    public function getAutoincrement(): bool
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_autoincrement;
    }

<<<<<<< HEAD
    /**
     * @param bool $flag
     *
     * @return Column
     */
    public function setAutoincrement($flag)
=======
    public function setAutoincrement(bool $flag): self
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->_autoincrement = $flag;

        return $this;
    }

<<<<<<< HEAD
    /**
     * @param string|null $comment
     *
     * @return Column
     */
    public function setComment($comment)
=======
    public function setComment(string $comment): self
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->_comment = $comment;

        return $this;
    }

<<<<<<< HEAD
    /** @return string|null */
    public function getComment()
=======
    public function getComment(): string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->_comment;
    }

    /**
<<<<<<< HEAD
     * @deprecated Use {@link setPlatformOption()} instead
     *
     * @param string $name
     * @param mixed  $value
     *
     * @return Column
     */
    public function setCustomSchemaOption($name, $value)
    {
        Deprecation::trigger(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/5476',
            'Column::setCustomSchemaOption() is deprecated. Use setPlatformOption() instead.',
        );

        $this->_customSchemaOptions[$name] = $value;
=======
     * @param list<string> $values
     *
     * @return $this
     */
    public function setValues(array $values): static
    {
        $this->_values = $values;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return $this;
    }

<<<<<<< HEAD
    /**
     * @deprecated Use {@link hasPlatformOption()} instead
     *
     * @param string $name
     *
     * @return bool
     */
    public function hasCustomSchemaOption($name)
    {
        Deprecation::trigger(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/5476',
            'Column::hasCustomSchemaOption() is deprecated. Use hasPlatformOption() instead.',
        );

        return isset($this->_customSchemaOptions[$name]);
    }

    /**
     * @deprecated Use {@link getPlatformOption()} instead
     *
     * @param string $name
     *
     * @return mixed
     */
    public function getCustomSchemaOption($name)
    {
        Deprecation::trigger(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/5476',
            'Column::getCustomSchemaOption() is deprecated. Use getPlatformOption() instead.',
        );

        return $this->_customSchemaOptions[$name];
    }

    /**
     * @deprecated Use {@link setPlatformOptions()} instead
     *
     * @param mixed[] $customSchemaOptions
     *
     * @return Column
     */
    public function setCustomSchemaOptions(array $customSchemaOptions)
    {
        Deprecation::trigger(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/5476',
            'Column::setCustomSchemaOptions() is deprecated. Use setPlatformOptions() instead.',
        );

        $this->_customSchemaOptions = $customSchemaOptions;

        return $this;
    }

    /**
     * @deprecated Use {@link getPlatformOptions()} instead
     *
     * @return mixed[]
     */
    public function getCustomSchemaOptions()
    {
        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/5476',
            'Column::getCustomSchemaOptions() is deprecated. Use getPlatformOptions() instead.',
        );

        return $this->_customSchemaOptions;
    }

    /** @return mixed[] */
    public function toArray()
    {
        return array_merge([
            'name'          => $this->_name,
            'type'          => $this->_type,
            'default'       => $this->_default,
            'notnull'       => $this->_notnull,
            'length'        => $this->_length,
            'precision'     => $this->_precision,
            'scale'         => $this->_scale,
            'fixed'         => $this->_fixed,
            'unsigned'      => $this->_unsigned,
            'autoincrement' => $this->_autoincrement,
            'columnDefinition' => $this->_columnDefinition,
            'comment' => $this->_comment,
        ], $this->_platformOptions, $this->_customSchemaOptions);
=======
    /** @return list<string> */
    public function getValues(): array
    {
        return $this->_values;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_merge([
            'name'             => $this->_name,
            'type'             => $this->_type,
            'default'          => $this->_default,
            'notnull'          => $this->_notnull,
            'length'           => $this->_length,
            'precision'        => $this->_precision,
            'scale'            => $this->_scale,
            'fixed'            => $this->_fixed,
            'unsigned'         => $this->_unsigned,
            'autoincrement'    => $this->_autoincrement,
            'columnDefinition' => $this->_columnDefinition,
            'comment'          => $this->_comment,
            'values'           => $this->_values,
        ], $this->_platformOptions);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
