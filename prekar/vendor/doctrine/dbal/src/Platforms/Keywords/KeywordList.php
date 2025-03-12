<?php

<<<<<<< HEAD
=======
declare(strict_types=1);

>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
namespace Doctrine\DBAL\Platforms\Keywords;

use function array_flip;
use function array_map;
use function strtoupper;

/**
 * Abstract interface for a SQL reserved keyword dictionary.
<<<<<<< HEAD
 *
 * @phpstan-consistent-constructor
=======
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
 */
abstract class KeywordList
{
    /** @var string[]|null */
    private ?array $keywords = null;

    /**
     * Checks if the given word is a keyword of this dialect/vendor platform.
<<<<<<< HEAD
     *
     * @param string $word
     *
     * @return bool
     */
    public function isKeyword($word)
=======
     */
    public function isKeyword(string $word): bool
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        if ($this->keywords === null) {
            $this->initializeKeywords();
        }

        return isset($this->keywords[strtoupper($word)]);
    }

<<<<<<< HEAD
    /** @return void */
    protected function initializeKeywords()
=======
    protected function initializeKeywords(): void
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
    {
        $this->keywords = array_flip(array_map('strtoupper', $this->getKeywords()));
    }

    /**
     * Returns the list of keywords.
     *
     * @return string[]
     */
<<<<<<< HEAD
    abstract protected function getKeywords();

    /**
     * Returns the name of this keyword list.
     *
     * @deprecated
     *
     * @return string
     */
    abstract public function getName();
=======
    abstract protected function getKeywords(): array;
>>>>>>> f6017e9 (Push des données, clear des var, ajout modifUtilisateur)
}
