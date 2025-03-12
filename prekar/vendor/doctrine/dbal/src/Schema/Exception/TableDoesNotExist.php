<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Schema\Exception;

use Doctrine\DBAL\Schema\SchemaException;
<<<<<<< HEAD

use function sprintf;

final class TableDoesNotExist extends SchemaException
{
    public static function new(string $tableName): self
    {
        return new self(
            sprintf('There is no table with name "%s" in the schema.', $tableName),
            self::TABLE_DOESNT_EXIST,
        );
=======
use LogicException;

use function sprintf;

final class TableDoesNotExist extends LogicException implements SchemaException
{
    public static function new(string $tableName): self
    {
        return new self(sprintf('There is no table with name "%s" in the schema.', $tableName));
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
