<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Exception;

use Doctrine\DBAL\Exception;

use function sprintf;

/** @internal */
<<<<<<< HEAD
final class NoKeyValue extends Exception
=======
final class NoKeyValue extends \Exception implements Exception
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
{
    public static function fromColumnCount(int $columnCount): self
    {
        return new self(
            sprintf(
                'Fetching as key-value pairs requires the result to contain at least 2 columns, %d given.',
                $columnCount,
            ),
        );
    }
}
