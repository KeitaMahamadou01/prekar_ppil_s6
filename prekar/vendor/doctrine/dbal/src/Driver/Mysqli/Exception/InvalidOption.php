<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Driver\Mysqli\Exception;

use Doctrine\DBAL\Driver\AbstractException;

use function sprintf;

/** @internal */
final class InvalidOption extends AbstractException
{
<<<<<<< HEAD
    /** @param mixed $value */
    public static function fromOption(int $option, $value): self
=======
    public static function fromOption(int $option, mixed $value): self
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return new self(
            sprintf('Failed to set option %d with value "%s"', $option, $value),
        );
    }
}
