<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Cache;

use Doctrine\DBAL\Exception;

<<<<<<< HEAD
class CacheException extends Exception
{
    /** @return CacheException */
    public static function noCacheKey()
    {
        return new self('No cache key was set.');
    }

    /** @return CacheException */
    public static function noResultDriverConfigured()
    {
        return new self('Trying to cache a query but no result driver is configured.');
    }
=======
class CacheException extends \Exception implements Exception
{
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
