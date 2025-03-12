<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Platforms;

<<<<<<< HEAD
final class DateIntervalUnit
{
    public const SECOND = 'SECOND';

    public const MINUTE = 'MINUTE';

    public const HOUR = 'HOUR';

    public const DAY = 'DAY';

    public const WEEK = 'WEEK';

    public const MONTH = 'MONTH';

    public const QUARTER = 'QUARTER';

    public const YEAR = 'YEAR';

    /** @codeCoverageIgnore */
    private function __construct()
    {
    }
=======
enum DateIntervalUnit: string
{
    case SECOND  = 'SECOND';
    case MINUTE  = 'MINUTE';
    case HOUR    = 'HOUR';
    case DAY     = 'DAY';
    case WEEK    = 'WEEK';
    case MONTH   = 'MONTH';
    case QUARTER = 'QUARTER';
    case YEAR    = 'YEAR';
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
