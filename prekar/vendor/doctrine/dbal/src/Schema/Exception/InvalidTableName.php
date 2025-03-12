<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Schema\Exception;

use Doctrine\DBAL\Schema\SchemaException;
<<<<<<< HEAD

use function sprintf;

final class InvalidTableName extends SchemaException
=======
use InvalidArgumentException;

use function sprintf;

final class InvalidTableName extends InvalidArgumentException implements SchemaException
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
{
    public static function new(string $tableName): self
    {
        return new self(sprintf('Invalid table name specified "%s".', $tableName));
    }
}
