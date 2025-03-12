<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Exception;

use InvalidArgumentException;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Exception;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

class MalformedDsnException extends InvalidArgumentException
{
    public static function new(): self
    {
        return new self('Malformed database connection URL');
    }
}
