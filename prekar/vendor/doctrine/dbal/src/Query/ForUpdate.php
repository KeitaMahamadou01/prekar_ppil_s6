<?php

declare(strict_types=1);

namespace Doctrine\DBAL\Query;

<<<<<<< HEAD
/** @internal */
final class ForUpdate
{
    private int $conflictResolutionMode;

    public function __construct(int $conflictResolutionMode)
    {
        $this->conflictResolutionMode = $conflictResolutionMode;
    }

    public function getConflictResolutionMode(): int
=======
use Doctrine\DBAL\Query\ForUpdate\ConflictResolutionMode;

/** @internal */
final class ForUpdate
{
    public function __construct(
        private readonly ConflictResolutionMode $conflictResolutionMode,
    ) {
    }

    public function getConflictResolutionMode(): ConflictResolutionMode
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        return $this->conflictResolutionMode;
    }
}
