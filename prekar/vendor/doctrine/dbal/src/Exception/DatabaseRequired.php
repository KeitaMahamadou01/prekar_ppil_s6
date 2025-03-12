<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Exception;

use Doctrine\DBAL\Exception;

use function sprintf;

<<<<<<< HEAD
class DatabaseRequired extends Exception
{
    public static function new(string $methodName): self
    {
        return new self(sprintf('A database is required for the method: %s.', $methodName));
=======
class DatabaseRequired extends \Exception implements Exception
{
    public static function new(string $methodName): self
    {
        return new self(
            sprintf(
                'A database is required for the method: %s.',
                $methodName,
            ),
        );
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
