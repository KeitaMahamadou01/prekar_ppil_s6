<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Schema\Exception;

use Doctrine\DBAL\Schema\SchemaException;
<<<<<<< HEAD

use function sprintf;

final class ForeignKeyDoesNotExist extends SchemaException
=======
use LogicException;

use function sprintf;

final class ForeignKeyDoesNotExist extends LogicException implements SchemaException
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
{
    public static function new(string $foreignKeyName, string $table): self
    {
        return new self(
            sprintf('There exists no foreign key with the name "%s" on table "%s".', $foreignKeyName, $table),
<<<<<<< HEAD
            self::FOREIGNKEY_DOESNT_EXIST,
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        );
    }
}
