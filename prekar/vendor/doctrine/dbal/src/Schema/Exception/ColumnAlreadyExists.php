<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Schema\Exception;

use Doctrine\DBAL\Schema\SchemaException;
<<<<<<< HEAD

use function sprintf;

final class ColumnAlreadyExists extends SchemaException
{
    public static function new(string $tableName, string $columnName): self
    {
        return new self(
            sprintf('The column "%s" on table "%s" already exists.', $columnName, $tableName),
            self::COLUMN_ALREADY_EXISTS,
        );
=======
use LogicException;

use function sprintf;

final class ColumnAlreadyExists extends LogicException implements SchemaException
{
    public static function new(string $tableName, string $columnName): self
    {
        return new self(sprintf('The column "%s" on table "%s" already exists.', $columnName, $tableName));
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
