<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Driver\IBMDB2\Exception;

use Doctrine\DBAL\Driver\AbstractException;

/** @internal */
final class PrepareFailed extends AbstractException
{
<<<<<<< HEAD
    /** @param array{message: string}|null $error */
=======
    /** @phpstan-param array{message: string, ...}|null $error */
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    public static function new(?array $error): self
    {
        if ($error === null) {
            return new self('Unknown error');
        }

        return new self($error['message']);
    }
}
