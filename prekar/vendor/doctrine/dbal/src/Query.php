<?php

declare(strict_types=1);

namespace Doctrine\DBAL;

<<<<<<< HEAD
use Doctrine\DBAL\Types\Type;

/**
 * An SQL query together with its bound parameters.
=======
/**
 * An SQL query together with its bound parameters.
 *
 * @phpstan-import-type WrapperParameterType from Connection
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
 */
final class Query
{
    /**
<<<<<<< HEAD
     * The SQL query.
     */
    private string $sql;

    /**
     * The parameters bound to the query.
     *
     * @var array<mixed>
     */
    private array $params;

    /**
     * The types of the parameters bound to the query.
     *
     * @var array<Type|int|string|null>
     */
    private array $types;

    /**
     * @param array<mixed>                $params
     * @param array<Type|int|string|null> $types
     */
    public function __construct(string $sql, array $params, array $types)
    {
        $this->sql    = $sql;
        $this->params = $params;
        $this->types  = $types;
=======
     * @param array<mixed> $params
     * @phpstan-param array<WrapperParameterType> $types
     */
    public function __construct(
        private readonly string $sql,
        private readonly array $params,
        private readonly array $types,
    ) {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function getSQL(): string
    {
        return $this->sql;
    }

    /** @return array<mixed> */
    public function getParams(): array
    {
        return $this->params;
    }

<<<<<<< HEAD
    /** @return array<Type|int|string|null> */
=======
    /** @phpstan-return array<WrapperParameterType> */
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    public function getTypes(): array
    {
        return $this->types;
    }
}
