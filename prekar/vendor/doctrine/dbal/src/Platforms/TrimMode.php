<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Platforms;

<<<<<<< HEAD
final class TrimMode
{
    public const UNSPECIFIED = 0;

    public const LEADING = 1;

    public const TRAILING = 2;

    public const BOTH = 3;

    /** @codeCoverageIgnore */
    private function __construct()
    {
    }
=======
enum TrimMode
{
    case UNSPECIFIED;
    case LEADING;
    case TRAILING;
    case BOTH;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
