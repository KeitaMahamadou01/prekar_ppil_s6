<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Schema\Exception;

use Doctrine\DBAL\Schema\SchemaException;
<<<<<<< HEAD

use function sprintf;

final class IndexDoesNotExist extends SchemaException
{
    public static function new(string $indexName, string $table): self
    {
        return new self(
            sprintf('Index "%s" does not exist on table "%s".', $indexName, $table),
            self::INDEX_DOESNT_EXIST,
        );
=======
use LogicException;

use function sprintf;

final class IndexDoesNotExist extends LogicException implements SchemaException
{
    public static function new(string $indexName, string $table): self
    {
        return new self(sprintf('Index "%s" does not exist on table "%s".', $indexName, $table));
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    }
}
