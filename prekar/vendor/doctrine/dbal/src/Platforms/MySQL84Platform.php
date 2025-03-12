<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Platforms;

use Doctrine\Deprecations\Deprecation;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Platforms;

use Doctrine\DBAL\Platforms\Keywords\KeywordList;
use Doctrine\DBAL\Platforms\Keywords\MySQL84Keywords;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

/**
 * Provides the behavior, features and SQL dialect of the MySQL 8.4 database platform.
 */
class MySQL84Platform extends MySQL80Platform
{
<<<<<<< HEAD
    /**
     * {@inheritDoc}
     *
     * @deprecated Implement {@see createReservedKeywordsList()} instead.
     */
    protected function getReservedKeywordsClass()
    {
        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/issues/4510',
            'MySQL84Platform::getReservedKeywordsClass() is deprecated,'
                . ' use MySQL84Platform::createReservedKeywordsList() instead.',
        );

        return Keywords\MySQL84Keywords::class;
=======
    protected function createReservedKeywordsList(): KeywordList
    {
        return new MySQL84Keywords();
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
