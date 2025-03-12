<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Query\Expression;

use Countable;
use Doctrine\Deprecations\Deprecation;
use ReturnTypeWillChange;

use function array_merge;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Query\Expression;

use Countable;

use function array_merge;
use function array_values;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use function count;
use function implode;

/**
 * Composite expression is responsible to build a group of similar expression.
<<<<<<< HEAD
=======
 *
 * This class is immutable.
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
 */
class CompositeExpression implements Countable
{
    /**
     * Constant that represents an AND composite expression.
     */
<<<<<<< HEAD
    public const TYPE_AND = 'AND';
=======
    final public const TYPE_AND = 'AND';
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Constant that represents an OR composite expression.
     */
<<<<<<< HEAD
    public const TYPE_OR = 'OR';

    /**
     * The instance type of composite expression.
     *
     * @var string
     */
    private $type;
=======
    final public const TYPE_OR = 'OR';
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * Each expression part of the composite expression.
     *
<<<<<<< HEAD
     * @var self[]|string[]
     */
    private array $parts = [];

    /**
     * @internal Use the and() / or() factory methods.
     *
     * @param string          $type  Instance type of composite expression.
     * @param self[]|string[] $parts Composition of expressions to be joined on composite expression.
     */
    public function __construct($type, array $parts = [])
    {
        $this->type = $type;

        $this->addMultiple($parts);

        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/3864',
            'Do not use CompositeExpression constructor directly, use static and() and or() factory methods.',
        );
    }

    /**
     * @param self|string $part
     * @param self|string ...$parts
     */
    public static function and($part, ...$parts): self
    {
        return new self(self::TYPE_AND, array_merge([$part], $parts));
    }

    /**
     * @param self|string $part
     * @param self|string ...$parts
     */
    public static function or($part, ...$parts): self
    {
        return new self(self::TYPE_OR, array_merge([$part], $parts));
    }

    /**
     * Adds multiple parts to composite expression.
     *
     * @deprecated This class will be made immutable. Use with() instead.
     *
     * @param self[]|string[] $parts
     *
     * @return CompositeExpression
     */
    public function addMultiple(array $parts = [])
    {
        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/issues/3844',
            'CompositeExpression::addMultiple() is deprecated, use CompositeExpression::with() instead.',
        );

        foreach ($parts as $part) {
            $this->add($part);
        }

        return $this;
    }

    /**
     * Adds an expression to composite expression.
     *
     * @deprecated This class will be made immutable. Use with() instead.
     *
     * @param mixed $part
     *
     * @return CompositeExpression
     */
    public function add($part)
    {
        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/issues/3844',
            'CompositeExpression::add() is deprecated, use CompositeExpression::with() instead.',
        );

        if ($part === null) {
            return $this;
        }

        if ($part instanceof self && count($part) === 0) {
            return $this;
        }

        $this->parts[] = $part;

        return $this;
=======
     * @var array<int, self|string>
     */
    private array $parts;

    /** @internal Use the and() / or() factory methods. */
    public function __construct(
        private readonly string $type,
        self|string $part,
        self|string ...$parts,
    ) {
        $this->parts = array_merge([$part], array_values($parts));
    }

    public static function and(self|string $part, self|string ...$parts): self
    {
        return new self(self::TYPE_AND, $part, ...$parts);
    }

    public static function or(self|string $part, self|string ...$parts): self
    {
        return new self(self::TYPE_OR, $part, ...$parts);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * Returns a new CompositeExpression with the given parts added.
<<<<<<< HEAD
     *
     * @param self|string $part
     * @param self|string ...$parts
     */
    public function with($part, ...$parts): self
    {
        $that = clone $this;

        $that->parts = array_merge($that->parts, [$part], $parts);
=======
     */
    public function with(self|string $part, self|string ...$parts): self
    {
        $that = clone $this;

        $that->parts = array_merge($that->parts, [$part], array_values($parts));
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        return $that;
    }

    /**
     * Retrieves the amount of expressions on composite expression.
     *
<<<<<<< HEAD
     * @return int
     * @phpstan-return int<0, max>
     */
    #[ReturnTypeWillChange]
    public function count()
=======
     * @phpstan-return int<0, max>
     */
    public function count(): int
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return count($this->parts);
    }

    /**
     * Retrieves the string representation of this composite expression.
<<<<<<< HEAD
     *
     * @return string
     */
    public function __toString()
=======
     */
    public function __toString(): string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($this->count() === 1) {
            return (string) $this->parts[0];
        }

        return '(' . implode(') ' . $this->type . ' (', $this->parts) . ')';
    }

    /**
     * Returns the type of this composite expression (AND/OR).
<<<<<<< HEAD
     *
     * @return string
     */
    public function getType()
=======
     */
    public function getType(): string
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->type;
    }
}
