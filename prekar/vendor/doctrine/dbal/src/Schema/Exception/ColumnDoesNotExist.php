<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Schema\Exception;

use Doctrine\DBAL\Schema\SchemaException;
<<<<<<< HEAD

use function sprintf;

final class ColumnDoesNotExist extends SchemaException
{
    public static function new(string $columnName, string $table): self
    {
        return new self(
            sprintf('There is no column with name "%s" on table "%s".', $columnName, $table),
            self::COLUMN_DOESNT_EXIST,
        );
=======
use LogicException;

use function sprintf;

final class ColumnDoesNotExist extends LogicException implements SchemaException
{
    public static function new(string $columnName, string $table): self
    {
        return new self(sprintf('There is no column with name "%s" on table "%s".', $columnName, $table));
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
