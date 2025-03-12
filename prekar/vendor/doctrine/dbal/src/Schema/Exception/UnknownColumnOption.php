<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Schema\Exception;

use Doctrine\DBAL\Schema\SchemaException;
<<<<<<< HEAD

use function sprintf;

final class UnknownColumnOption extends SchemaException
=======
use InvalidArgumentException;

use function sprintf;

final class UnknownColumnOption extends InvalidArgumentException implements SchemaException
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
{
    public static function new(string $name): self
    {
        return new self(
            sprintf('The "%s" column option is not supported.', $name),
        );
    }
}
