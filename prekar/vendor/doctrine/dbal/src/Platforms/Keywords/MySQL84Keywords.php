<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Platforms\Keywords;

<<<<<<< HEAD
use Doctrine\Deprecations\Deprecation;

=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
use function array_diff;
use function array_merge;

/**
 * MySQL 8.4 reserved keywords list.
 */
class MySQL84Keywords extends MySQL80Keywords
{
    /**
     * {@inheritDoc}
     *
<<<<<<< HEAD
     * @deprecated
     */
    public function getName()
    {
        Deprecation::triggerIfCalledFromOutside(
            'doctrine/dbal',
            'https://github.com/doctrine/dbal/pull/5433',
            'MySQL84Keywords::getName() is deprecated.',
        );

        return 'MySQL84';
    }

    /**
     * {@inheritDoc}
     *
     * @link https://dev.mysql.com/doc/refman/8.4/en/keywords.html
     */
    protected function getKeywords()
=======
     * @link https://dev.mysql.com/doc/refman/8.4/en/keywords.html
     */
    protected function getKeywords(): array
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $keywords = parent::getKeywords();

        // Removed Keywords and Reserved Words
        $keywords = array_diff($keywords, [
            'MASTER_BIND',
            'MASTER_SSL_VERIFY_SERVER_CERT',
        ]);

        // New Keywords and Reserved Words
        $keywords = array_merge($keywords, [
            'AUTO',
            'BERNOULLI',
            'GTIDS',
            'LOG',
            'MANUAL',
            'PARALLEL',
            'PARSE_TREE',
            'QUALIFY',
            'S3',
            'TABLESAMPLE',
        ]);

        return $keywords;
    }
}
