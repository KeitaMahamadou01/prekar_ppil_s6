<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Driver\IBMDB2;

use SensitiveParameter;

use function implode;
use function sprintf;
<<<<<<< HEAD
use function strpos;
=======
use function str_contains;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

/**
 * IBM DB2 DSN
 */
final class DataSourceName
{
<<<<<<< HEAD
    private string $string;

    private function __construct(
        #[SensitiveParameter]
        string $string
    ) {
        $this->string = $string;
=======
    private function __construct(
        #[SensitiveParameter]
        private readonly string $string,
    ) {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }

    public function toString(): string
    {
        return $this->string;
    }

    /**
     * Creates the object from an array representation
     *
     * @param array<string,mixed> $params
     */
    public static function fromArray(
        #[SensitiveParameter]
<<<<<<< HEAD
        array $params
=======
        array $params,
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    ): self {
        $chunks = [];

        foreach ($params as $key => $value) {
            $chunks[] = sprintf('%s=%s', $key, $value);
        }

        return new self(implode(';', $chunks));
    }

    /**
     * Creates the object from the given DBAL connection parameters.
     *
     * @param array<string,mixed> $params
     */
<<<<<<< HEAD
    public static function fromConnectionParameters(
        #[SensitiveParameter]
        array $params
    ): self {
        if (isset($params['dbname']) && strpos($params['dbname'], '=') !== false) {
=======
    public static function fromConnectionParameters(#[SensitiveParameter]
    array $params,): self
    {
        if (isset($params['dbname']) && str_contains($params['dbname'], '=')) {
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            return new self($params['dbname']);
        }

        $dsnParams = [];

        foreach (
            [
                'host'     => 'HOSTNAME',
                'port'     => 'PORT',
                'protocol' => 'PROTOCOL',
                'dbname'   => 'DATABASE',
                'user'     => 'UID',
                'password' => 'PWD',
            ] as $dbalParam => $dsnParam
        ) {
            if (! isset($params[$dbalParam])) {
                continue;
            }

            $dsnParams[$dsnParam] = $params[$dbalParam];
        }

        return self::fromArray($dsnParams);
    }
}
