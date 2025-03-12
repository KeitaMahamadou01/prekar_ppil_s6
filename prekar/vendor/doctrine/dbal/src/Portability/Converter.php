<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Portability;

<<<<<<< HEAD
=======
use Closure;

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use function array_change_key_case;
use function array_map;
use function array_reduce;
use function is_string;
use function rtrim;
<<<<<<< HEAD
=======
use function strtolower;
use function strtoupper;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

use const CASE_LOWER;
use const CASE_UPPER;

final class Converter
{
    public const CASE_LOWER = CASE_LOWER;
    public const CASE_UPPER = CASE_UPPER;

<<<<<<< HEAD
    /** @var callable */
    private $convertNumeric;

    /** @var callable */
    private $convertAssociative;

    /** @var callable */
    private $convertOne;

    /** @var callable */
    private $convertAllNumeric;

    /** @var callable */
    private $convertAllAssociative;

    /** @var callable */
    private $convertFirstColumn;
=======
    private readonly Closure $convertNumeric;
    private readonly Closure $convertAssociative;
    private readonly Closure $convertOne;
    private readonly Closure $convertAllNumeric;
    private readonly Closure $convertAllAssociative;
    private readonly Closure $convertFirstColumn;
    private readonly Closure $convertColumnName;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

    /**
     * @param bool                                   $convertEmptyStringToNull Whether each empty string should
     *                                                                         be converted to NULL
     * @param bool                                   $rightTrimString          Whether each string should right-trimmed
     * @param self::CASE_LOWER|self::CASE_UPPER|null $case                     Convert the case of the column names
     *                                                                         (one of {@see self::CASE_LOWER} and
     *                                                                         {@see self::CASE_UPPER})
     */
    public function __construct(bool $convertEmptyStringToNull, bool $rightTrimString, ?int $case)
    {
        $convertValue       = $this->createConvertValue($convertEmptyStringToNull, $rightTrimString);
        $convertNumeric     = $this->createConvertRow($convertValue, null);
        $convertAssociative = $this->createConvertRow($convertValue, $case);

<<<<<<< HEAD
        $this->convertNumeric     = $this->createConvert($convertNumeric, [self::class, 'id']);
        $this->convertAssociative = $this->createConvert($convertAssociative, [self::class, 'id']);
        $this->convertOne         = $this->createConvert($convertValue, [self::class, 'id']);

        $this->convertAllNumeric     = $this->createConvertAll($convertNumeric, [self::class, 'id']);
        $this->convertAllAssociative = $this->createConvertAll($convertAssociative, [self::class, 'id']);
        $this->convertFirstColumn    = $this->createConvertAll($convertValue, [self::class, 'id']);
=======
        $this->convertNumeric     = $this->createConvert($convertNumeric);
        $this->convertAssociative = $this->createConvert($convertAssociative);
        $this->convertOne         = $this->createConvert($convertValue);

        $this->convertAllNumeric     = $this->createConvertAll($convertNumeric);
        $this->convertAllAssociative = $this->createConvertAll($convertAssociative);
        $this->convertFirstColumn    = $this->createConvertAll($convertValue);

        $this->convertColumnName = match ($case) {
            null => static fn (string $name) => $name,
            self::CASE_LOWER => strtolower(...),
            self::CASE_UPPER => strtoupper(...),
        };
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * @param array<int,mixed>|false $row
     *
     * @return list<mixed>|false
     */
<<<<<<< HEAD
    public function convertNumeric($row)
=======
    public function convertNumeric(array|false $row): array|false
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return ($this->convertNumeric)($row);
    }

    /**
     * @param array<string,mixed>|false $row
     *
     * @return array<string,mixed>|false
     */
<<<<<<< HEAD
    public function convertAssociative($row)
=======
    public function convertAssociative(array|false $row): array|false
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return ($this->convertAssociative)($row);
    }

<<<<<<< HEAD
    /**
     * @param mixed|false $value
     *
     * @return mixed|false
     */
    public function convertOne($value)
=======
    public function convertOne(mixed $value): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return ($this->convertOne)($value);
    }

    /**
     * @param list<list<mixed>> $data
     *
     * @return list<list<mixed>>
     */
    public function convertAllNumeric(array $data): array
    {
        return ($this->convertAllNumeric)($data);
    }

    /**
     * @param list<array<string,mixed>> $data
     *
     * @return list<array<string,mixed>>
     */
    public function convertAllAssociative(array $data): array
    {
        return ($this->convertAllAssociative)($data);
    }

    /**
     * @param list<mixed> $data
     *
     * @return list<mixed>
     */
    public function convertFirstColumn(array $data): array
    {
        return ($this->convertFirstColumn)($data);
    }

<<<<<<< HEAD
=======
    public function convertColumnName(string $name): string
    {
        return ($this->convertColumnName)($name);
    }

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    /**
     * @param T $value
     *
     * @return T
     *
     * @template T
     */
<<<<<<< HEAD
    private static function id($value)
=======
    private static function id(mixed $value): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $value;
    }

    /**
     * @param T $value
     *
     * @return T|null
     *
     * @template T
     */
<<<<<<< HEAD
    private static function convertEmptyStringToNull($value)
=======
    private static function convertEmptyStringToNull(mixed $value): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($value === '') {
            return null;
        }

        return $value;
    }

    /**
     * @param T $value
     *
     * @return T|string
     * @phpstan-return (T is string ? string : T)
     *
     * @template T
     */
<<<<<<< HEAD
    private static function rightTrimString($value)
=======
    private static function rightTrimString(mixed $value): mixed
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if (! is_string($value)) {
            return $value;
        }

        return rtrim($value);
    }

    /**
     * Creates a function that will convert each individual value retrieved from the database
     *
     * @param bool $convertEmptyStringToNull Whether each empty string should be converted to NULL
     * @param bool $rightTrimString          Whether each string should right-trimmed
     *
<<<<<<< HEAD
     * @return callable|null The resulting function or NULL if no conversion is needed
     */
    private function createConvertValue(bool $convertEmptyStringToNull, bool $rightTrimString): ?callable
=======
     * @return Closure|null The resulting function or NULL if no conversion is needed
     */
    private function createConvertValue(bool $convertEmptyStringToNull, bool $rightTrimString): ?Closure
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $functions = [];

        if ($convertEmptyStringToNull) {
<<<<<<< HEAD
            $functions[] = [self::class, 'convertEmptyStringToNull'];
        }

        if ($rightTrimString) {
            $functions[] = [self::class, 'rightTrimString'];
=======
            $functions[] = self::convertEmptyStringToNull(...);
        }

        if ($rightTrimString) {
            $functions[] = self::rightTrimString(...);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        }

        return $this->compose(...$functions);
    }

    /**
     * Creates a function that will convert each array-row retrieved from the database
     *
<<<<<<< HEAD
     * @param callable|null                          $function The function that will convert each value
     * @param self::CASE_LOWER|self::CASE_UPPER|null $case     Column name case
     *
     * @return callable|null The resulting function or NULL if no conversion is needed
     */
    private function createConvertRow(?callable $function, ?int $case): ?callable
=======
     * @param Closure|null                           $function The function that will convert each value
     * @param self::CASE_LOWER|self::CASE_UPPER|null $case     Column name case
     *
     * @return Closure|null The resulting function or NULL if no conversion is needed
     */
    private function createConvertRow(?Closure $function, ?int $case): ?Closure
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $functions = [];

        if ($function !== null) {
            $functions[] = $this->createMapper($function);
        }

        if ($case !== null) {
<<<<<<< HEAD
            $functions[] = static function (array $row) use ($case): array {
                return array_change_key_case($row, $case);
            };
=======
            $functions[] = static fn (array $row): array => array_change_key_case($row, $case);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        }

        return $this->compose(...$functions);
    }

    /**
     * Creates a function that will be applied to the return value of Statement::fetch*()
     * or an identity function if no conversion is needed
     *
<<<<<<< HEAD
     * @param callable|null $function The function that will convert each tow
     * @param callable      $id       Identity function
     */
    private function createConvert(?callable $function, callable $id): callable
    {
        if ($function === null) {
            return $id;
=======
     * @param Closure|null $function The function that will convert each tow
     */
    private function createConvert(?Closure $function): Closure
    {
        if ($function === null) {
            return self::id(...);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        }

        return /**
                * @param T $value
                *
                * @phpstan-return (T is false ? false : T)
                *
                * @template T
                */
<<<<<<< HEAD
            static function ($value) use ($function) {
=======
            static function (mixed $value) use ($function): mixed {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
                if ($value === false) {
                    return false;
                }

                return $function($value);
            };
    }

    /**
     * Creates a function that will be applied to the return value of Statement::fetchAll*()
     * or an identity function if no transformation is required
     *
<<<<<<< HEAD
     * @param callable|null $function The function that will transform each value
     * @param callable      $id       Identity function
     */
    private function createConvertAll(?callable $function, callable $id): callable
    {
        if ($function === null) {
            return $id;
=======
     * @param Closure|null $function The function that will transform each value
     */
    private function createConvertAll(?Closure $function): Closure
    {
        if ($function === null) {
            return self::id(...);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        }

        return $this->createMapper($function);
    }

    /**
     * Creates a function that maps each value of the array using the given function
     *
<<<<<<< HEAD
     * @param callable $function The function that maps each value of the array
     */
    private function createMapper(callable $function): callable
    {
        return static function (array $array) use ($function): array {
            return array_map($function, $array);
        };
=======
     * @param Closure $function The function that maps each value of the array
     *
     * @return Closure(array<mixed>):array<mixed>
     */
    private function createMapper(Closure $function): Closure
    {
        return static fn (array $array): array => array_map($function, $array);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    /**
     * Creates a composition of the given set of functions
     *
<<<<<<< HEAD
     * @param callable(T):T ...$functions The functions to compose
     *
     * @return callable(T):T|null
     *
     * @template T
     */
    private function compose(callable ...$functions): ?callable
    {
        return array_reduce($functions, static function (?callable $carry, callable $item): callable {
=======
     * @param Closure(T):T ...$functions The functions to compose
     *
     * @return Closure(T):T|null
     *
     * @template T
     */
    private function compose(Closure ...$functions): ?Closure
    {
        return array_reduce($functions, static function (?Closure $carry, Closure $item): Closure {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            if ($carry === null) {
                return $item;
            }

            return /**
                    * @param T $value
                    *
                    * @return T
                    *
                    * @template T
                    */
<<<<<<< HEAD
                static function ($value) use ($carry, $item) {
                    return $item($carry($value));
                };
=======
                static fn (mixed $value): mixed => $item($carry($value));
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        });
    }
}
