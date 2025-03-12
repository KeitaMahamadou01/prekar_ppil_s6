<?php

<<<<<<< HEAD
namespace Doctrine\DBAL\Platforms\Keywords;

use Doctrine\Deprecations\Deprecation;
=======
declare(strict_types=1);

namespace Doctrine\DBAL\Platforms\Keywords;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)

/**
 * MySQL Keywordlist.
 */
class MySQLKeywords extends KeywordList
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
            'MySQLKeywords::getName() is deprecated.',
        );

        return 'MySQL';
    }

    /**
     * {@inheritDoc}
     */
    protected function getKeywords()
=======
     * @link https://dev.mysql.com/doc/mysqld-version-reference/en/keywords-5-7.html
     */
    protected function getKeywords(): array
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return [
            'ACCESSIBLE',
            'ADD',
            'ALL',
            'ALTER',
            'ANALYZE',
            'AND',
            'AS',
            'ASC',
            'ASENSITIVE',
            'BEFORE',
            'BETWEEN',
            'BIGINT',
            'BINARY',
            'BLOB',
            'BOTH',
            'BY',
            'CALL',
            'CASCADE',
            'CASE',
            'CHANGE',
            'CHAR',
            'CHARACTER',
            'CHECK',
            'COLLATE',
            'COLUMN',
            'CONDITION',
<<<<<<< HEAD
            'CONNECTION',
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'CONSTRAINT',
            'CONTINUE',
            'CONVERT',
            'CREATE',
            'CROSS',
            'CURRENT_DATE',
            'CURRENT_TIME',
            'CURRENT_TIMESTAMP',
            'CURRENT_USER',
            'CURSOR',
            'DATABASE',
            'DATABASES',
            'DAY_HOUR',
            'DAY_MICROSECOND',
            'DAY_MINUTE',
            'DAY_SECOND',
            'DEC',
            'DECIMAL',
            'DECLARE',
            'DEFAULT',
            'DELAYED',
            'DELETE',
            'DESC',
            'DESCRIBE',
            'DETERMINISTIC',
            'DISTINCT',
            'DISTINCTROW',
            'DIV',
            'DOUBLE',
            'DROP',
            'DUAL',
            'EACH',
            'ELSE',
            'ELSEIF',
            'ENCLOSED',
            'ESCAPED',
            'EXISTS',
            'EXIT',
            'EXPLAIN',
            'FALSE',
            'FETCH',
            'FLOAT',
            'FLOAT4',
            'FLOAT8',
            'FOR',
            'FORCE',
            'FOREIGN',
            'FROM',
            'FULLTEXT',
<<<<<<< HEAD
            'GENERAL',
            'GOTO',
=======
            'GENERATED',
            'GET',
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'GRANT',
            'GROUP',
            'HAVING',
            'HIGH_PRIORITY',
            'HOUR_MICROSECOND',
            'HOUR_MINUTE',
            'HOUR_SECOND',
            'IF',
            'IGNORE',
<<<<<<< HEAD
            'IGNORE_SERVER_IDS',
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'IN',
            'INDEX',
            'INFILE',
            'INNER',
            'INOUT',
            'INSENSITIVE',
            'INSERT',
            'INT',
            'INT1',
            'INT2',
            'INT3',
            'INT4',
            'INT8',
            'INTEGER',
            'INTERVAL',
            'INTO',
<<<<<<< HEAD
=======
            'IO_AFTER_GTIDS',
            'IO_BEFORE_GTIDS',
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'IS',
            'ITERATE',
            'JOIN',
            'KEY',
            'KEYS',
            'KILL',
<<<<<<< HEAD
            'LABEL',
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'LEADING',
            'LEAVE',
            'LEFT',
            'LIKE',
            'LIMIT',
            'LINEAR',
            'LINES',
            'LOAD',
            'LOCALTIME',
            'LOCALTIMESTAMP',
            'LOCK',
            'LONG',
            'LONGBLOB',
            'LONGTEXT',
            'LOOP',
            'LOW_PRIORITY',
<<<<<<< HEAD
            'MASTER_HEARTBEAT_PERIOD',
=======
            'MASTER_BIND',
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'MASTER_SSL_VERIFY_SERVER_CERT',
            'MATCH',
            'MAXVALUE',
            'MEDIUMBLOB',
            'MEDIUMINT',
            'MEDIUMTEXT',
            'MIDDLEINT',
            'MINUTE_MICROSECOND',
            'MINUTE_SECOND',
            'MOD',
            'MODIFIES',
            'NATURAL',
            'NO_WRITE_TO_BINLOG',
            'NOT',
            'NULL',
            'NUMERIC',
            'ON',
            'OPTIMIZE',
<<<<<<< HEAD
=======
            'OPTIMIZER_COSTS',
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'OPTION',
            'OPTIONALLY',
            'OR',
            'ORDER',
            'OUT',
            'OUTER',
            'OUTFILE',
            'PARTITION',
            'PRECISION',
            'PRIMARY',
            'PROCEDURE',
            'PURGE',
<<<<<<< HEAD
            'RAID0',
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'RANGE',
            'READ',
            'READ_WRITE',
            'READS',
            'REAL',
<<<<<<< HEAD
            'RECURSIVE',
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'REFERENCES',
            'REGEXP',
            'RELEASE',
            'RENAME',
            'REPEAT',
            'REPLACE',
            'REQUIRE',
            'RESIGNAL',
            'RESTRICT',
            'RETURN',
            'REVOKE',
            'RIGHT',
            'RLIKE',
<<<<<<< HEAD
            'ROWS',
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'SCHEMA',
            'SCHEMAS',
            'SECOND_MICROSECOND',
            'SELECT',
            'SENSITIVE',
            'SEPARATOR',
            'SET',
            'SHOW',
            'SIGNAL',
<<<<<<< HEAD
            'SLOW',
            'SMALLINT',
            'SONAME',
=======
            'SMALLINT',
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'SPATIAL',
            'SPECIFIC',
            'SQL',
            'SQL_BIG_RESULT',
            'SQL_CALC_FOUND_ROWS',
            'SQL_SMALL_RESULT',
            'SQLEXCEPTION',
            'SQLSTATE',
            'SQLWARNING',
            'SSL',
            'STARTING',
<<<<<<< HEAD
=======
            'STORED',
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'STRAIGHT_JOIN',
            'TABLE',
            'TERMINATED',
            'THEN',
            'TINYBLOB',
            'TINYINT',
            'TINYTEXT',
            'TO',
            'TRAILING',
            'TRIGGER',
            'TRUE',
            'UNDO',
            'UNION',
            'UNIQUE',
            'UNLOCK',
            'UNSIGNED',
            'UPDATE',
            'USAGE',
            'USE',
            'USING',
            'UTC_DATE',
            'UTC_TIME',
            'UTC_TIMESTAMP',
            'VALUES',
            'VARBINARY',
            'VARCHAR',
            'VARCHARACTER',
            'VARYING',
<<<<<<< HEAD
=======
            'VIRTUAL',
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'WHEN',
            'WHERE',
            'WHILE',
            'WITH',
            'WRITE',
<<<<<<< HEAD
            'X509',
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
            'XOR',
            'YEAR_MONTH',
            'ZEROFILL',
        ];
    }
}
