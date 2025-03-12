<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL;

use Doctrine\DBAL\ArrayParameters\Exception\MissingNamedParameter;
use Doctrine\DBAL\ArrayParameters\Exception\MissingPositionalParameter;
use Doctrine\DBAL\SQL\Parser\Visitor;
use Doctrine\DBAL\Types\Type;

use function array_fill;
use function array_key_exists;
use function count;
use function implode;
use function substr;

<<<<<<< HEAD
final class ExpandArrayParameters implements Visitor
{
    /** @var array<int,mixed>|array<string,mixed> */
    private array $originalParameters;

    /** @var array<int,Type|int|string|null>|array<string,Type|int|string|null> */
    private array $originalTypes;

=======
/** @phpstan-import-type WrapperParameterTypeArray from Connection */
final class ExpandArrayParameters implements Visitor
{
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    private int $originalParameterIndex = 0;

    /** @var list<string> */
    private array $convertedSQL = [];

    /** @var list<mixed> */
    private array $convertedParameters = [];

<<<<<<< HEAD
    /** @var array<int,Type|int|string|null> */
    private array $convertedTypes = [];

    /**
     * @param array<int, mixed>|array<string, mixed>                             $parameters
     * @param array<int,Type|int|string|null>|array<string,Type|int|string|null> $types
     */
    public function __construct(array $parameters, array $types)
    {
        $this->originalParameters = $parameters;
        $this->originalTypes      = $types;
=======
    /** @var array<int<0, max>,string|ParameterType|Type> */
    private array $convertedTypes = [];

    /**
     * @param array<int, mixed>|array<string, mixed> $parameters
     * @phpstan-param WrapperParameterTypeArray $types
     */
    public function __construct(
        private readonly array $parameters,
        private readonly array $types,
    ) {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function acceptPositionalParameter(string $sql): void
    {
        $index = $this->originalParameterIndex;

<<<<<<< HEAD
        if (! array_key_exists($index, $this->originalParameters)) {
            throw MissingPositionalParameter::new($index);
        }

        $this->acceptParameter($index, $this->originalParameters[$index]);
=======
        if (! array_key_exists($index, $this->parameters)) {
            throw MissingPositionalParameter::new($index);
        }

        $this->acceptParameter($index, $this->parameters[$index]);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

        $this->originalParameterIndex++;
    }

    public function acceptNamedParameter(string $sql): void
    {
        $name = substr($sql, 1);

<<<<<<< HEAD
        if (! array_key_exists($name, $this->originalParameters)) {
            throw MissingNamedParameter::new($name);
        }

        $this->acceptParameter($name, $this->originalParameters[$name]);
=======
        if (! array_key_exists($name, $this->parameters)) {
            throw MissingNamedParameter::new($name);
        }

        $this->acceptParameter($name, $this->parameters[$name]);
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function acceptOther(string $sql): void
    {
        $this->convertedSQL[] = $sql;
    }

    public function getSQL(): string
    {
        return implode('', $this->convertedSQL);
    }

    /** @return list<mixed> */
    public function getParameters(): array
    {
        return $this->convertedParameters;
    }

<<<<<<< HEAD
    /**
     * @param int|string $key
     * @param mixed      $value
     */
    private function acceptParameter($key, $value): void
    {
        if (! isset($this->originalTypes[$key])) {
=======
    private function acceptParameter(int|string $key, mixed $value): void
    {
        if (! isset($this->types[$key])) {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            $this->convertedSQL[]        = '?';
            $this->convertedParameters[] = $value;

            return;
        }

<<<<<<< HEAD
        $type = $this->originalTypes[$key];

        if (
            $type !== ArrayParameterType::INTEGER
            && $type !== ArrayParameterType::STRING
            && $type !== ArrayParameterType::ASCII
            && $type !== ArrayParameterType::BINARY
        ) {
=======
        $type = $this->types[$key];

        if (! $type instanceof ArrayParameterType) {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            $this->appendTypedParameter([$value], $type);

            return;
        }

        if (count($value) === 0) {
            $this->convertedSQL[] = 'NULL';

            return;
        }

        $this->appendTypedParameter($value, ArrayParameterType::toElementParameterType($type));
    }

<<<<<<< HEAD
    /** @return array<int,Type|int|string|null> */
=======
    /** @return array<int<0, max>,string|ParameterType|Type> */
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    public function getTypes(): array
    {
        return $this->convertedTypes;
    }

<<<<<<< HEAD
    /**
     * @param list<mixed>          $values
     * @param Type|int|string|null $type
     */
    private function appendTypedParameter(array $values, $type): void
=======
    /** @param list<mixed> $values */
    private function appendTypedParameter(array $values, string|ParameterType|Type $type): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->convertedSQL[] = implode(', ', array_fill(0, count($values), '?'));

        $index = count($this->convertedParameters);

        foreach ($values as $value) {
            $this->convertedParameters[]  = $value;
            $this->convertedTypes[$index] = $type;

            $index++;
        }
    }
}
