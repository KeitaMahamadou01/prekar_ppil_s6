<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Schema\Exception;

use Doctrine\DBAL\Schema\SchemaException;
<<<<<<< HEAD

use function sprintf;

final class UniqueConstraintDoesNotExist extends SchemaException
=======
use LogicException;

use function sprintf;

final class UniqueConstraintDoesNotExist extends LogicException implements SchemaException
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
{
    public static function new(string $constraintName, string $table): self
    {
        return new self(
            sprintf('There exists no unique constraint with the name "%s" on table "%s".', $constraintName, $table),
<<<<<<< HEAD
            self::CONSTRAINT_DOESNT_EXIST,
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
        );
    }
}
